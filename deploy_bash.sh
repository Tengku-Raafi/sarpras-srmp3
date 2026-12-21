#!/usr/bin/env bash
# =============================================================================
#  deploy_bash.sh — Sarpras SRMP 3 Pekanbaru
#
#  PASANG SEKALI (di server):   bash deploy_bash.sh --install
#  LALU TIAP DEPLOY, cukup:     deploy
#
#  Urutan otomatis:
#    cek kondisi -> maintenance ON -> git pull -> composer install ->
#    (opsional backup DB) -> migrate -> bersihkan & bangun ulang cache ->
#    (opsional izin storage / reload PHP-FPM) -> maintenance OFF
#
#  Pengaturan tetap: buat file  .deploy.env  di folder proyek (tidak ikut git), contoh:
#      BACKUP_DB=1
#      RELOAD_PHP=php8.4-fpm
#      WEB_USER=www-data
#  (lihat deploy/deploy.env.example). Env var di command line mengalahkan isi file.
#
#  Opsi lain:  BRANCH=master deploy     |     deploy --help
# =============================================================================

set -Eeuo pipefail

# Seluruh isi dibungkus fungsi: kalau git pull mengubah file ini saat berjalan,
# bash sudah membaca semuanya ke memori sehingga eksekusi tidak kacau.
main() {
  # Lokasi asli skrip (tetap benar walau dipanggil lewat symlink /usr/local/bin/deploy)
  local SELF ROOT
  SELF="$(readlink -f "${BASH_SOURCE[0]}")"
  ROOT="$(dirname "$SELF")"

  local C_OK=$'\e[32m' C_WARN=$'\e[33m' C_ERR=$'\e[31m' C_OFF=$'\e[0m'
  step() { echo; echo "${C_OK}==>${C_OFF} $*"; }
  warn() { echo "${C_WARN}[peringatan]${C_OFF} $*"; }
  die()  { echo "${C_ERR}[gagal]${C_OFF} $*" >&2; exit 1; }

  case "${1:-}" in
    --install)
      local BIN_DIR="${DEPLOY_BIN_DIR:-/usr/local/bin}"
      chmod +x "$SELF"
      if [ -w "$BIN_DIR" ]; then ln -sf "$SELF" "$BIN_DIR/deploy"; else sudo ln -sf "$SELF" "$BIN_DIR/deploy"; fi
      echo "${C_OK}Terpasang.${C_OFF} Mulai sekarang cukup ketik:  deploy"
      echo "(proyek: $ROOT)"
      return 0
      ;;
    --help|-h)
      sed -n '2,22p' "$SELF" | sed 's/^# \{0,1\}//'
      return 0
      ;;
    "") ;;
    *) die "Opsi tidak dikenal: $1  (coba: deploy --help)" ;;
  esac

  cd "$ROOT"

  # Pengaturan tetap (opsional). Env var yang sudah di-set di command line tidak ditimpa.
  if [ -f .deploy.env ]; then
    local line key val
    while IFS= read -r line || [ -n "$line" ]; do
      case "$line" in ''|'#'*) continue ;; esac
      key="${line%%=*}"; val="${line#*=}"
      [[ "$key" =~ ^(BRANCH|BACKUP_DB|RELOAD_PHP|WEB_USER)$ ]] || continue
      [ -n "${!key:-}" ] || export "$key=$val"
    done < .deploy.env
  fi

  local DOWN=0
  on_error() {
    echo >&2
    echo "${C_ERR}[gagal]${C_OFF} Deploy berhenti di baris $1." >&2
    if [ "$DOWN" = "1" ]; then
      echo "Situs MASIH dalam mode maintenance. Setelah masalah diperbaiki jalankan:" >&2
      echo "    php artisan up" >&2
    fi
  }
  trap 'on_error $LINENO' ERR

  step "Cek kondisi awal"
  [ -f artisan ]  || die "File 'artisan' tidak ditemukan di $ROOT."
  [ -d .git ]     || die "Folder ini bukan repositori git."
  command -v php      >/dev/null || die "php tidak ditemukan."
  command -v composer >/dev/null || die "composer tidak ditemukan."
  [ -f .env ]     || die "File .env tidak ada. Salin dari .env.example lalu isi dulu."
  [ "$(id -u)" -ne 0 ] || warn "Dijalankan sebagai root: file hasil git/composer akan dimiliki root. Lebih aman pakai user biasa pemilik proyek."

  if ! git diff --quiet || ! git diff --cached --quiet; then
    die "Ada perubahan lokal yang belum di-commit di server. Commit/stash dulu supaya git pull tidak bentrok."
  fi

  env_val() { grep -E "^$1=" .env | head -1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'\$//" || true; }
  [ "$(env_val APP_ENV)"   = "production" ] || warn "APP_ENV bukan 'production' (sekarang: '$(env_val APP_ENV)')."
  [ "$(env_val APP_DEBUG)" = "false" ]      || warn "APP_DEBUG bukan 'false' — di server produksi harus false."

  local BRANCH_NOW="${BRANCH:-$(git rev-parse --abbrev-ref HEAD)}"

  step "Aktifkan mode maintenance"
  php artisan down --retry=60 --refresh=15
  DOWN=1

  step "Tarik kode terbaru dari origin/${BRANCH_NOW}"
  git fetch origin "$BRANCH_NOW"
  git pull --ff-only origin "$BRANCH_NOW"

  step "Install dependensi composer (production)"
  composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

  if [ ! -L public/storage ]; then
    step "Buat symlink storage"
    php artisan storage:link
  fi

  if [ "${BACKUP_DB:-0}" = "1" ]; then
    step "Backup database"
    command -v mysqldump >/dev/null || die "BACKUP_DB=1 tapi mysqldump tidak ditemukan."
    mkdir -p storage/backups
    local FILE DB_PORT_VAL
    FILE="storage/backups/db-$(date +%Y%m%d-%H%M%S).sql.gz"
    DB_PORT_VAL="$(env_val DB_PORT)"
    MYSQL_PWD="$(env_val DB_PASSWORD)" mysqldump \
      -h "$(env_val DB_HOST)" -P "${DB_PORT_VAL:-3306}" \
      -u "$(env_val DB_USERNAME)" --single-transaction --no-tablespaces \
      "$(env_val DB_DATABASE)" | gzip > "$FILE"
    echo "Backup tersimpan: $FILE"
    # simpan 7 backup terbaru saja
    ls -1t storage/backups/db-*.sql.gz 2>/dev/null | tail -n +8 | xargs -r rm --
  fi

  step "Jalankan migrasi database"
  php artisan migrate --force

  step "Bersihkan lalu bangun ulang cache"
  php artisan optimize:clear
  php artisan optimize
  php artisan queue:restart || true

  if [ -n "${WEB_USER:-}" ]; then
    step "Atur izin storage & bootstrap/cache untuk ${WEB_USER}"
    sudo chown -R "$WEB_USER":"$WEB_USER" storage bootstrap/cache
    sudo chmod -R ug+rwX storage bootstrap/cache
  fi

  if [ -n "${RELOAD_PHP:-}" ]; then
    step "Reload ${RELOAD_PHP} (segarkan OPcache)"
    sudo systemctl reload "$RELOAD_PHP"
  fi

  step "Matikan mode maintenance"
  php artisan up
  DOWN=0

  echo
  echo "${C_OK}Deploy selesai.${C_OFF} Versi sekarang: $(git log -1 --format='%h %s')"
}

main "$@"
exit $?
