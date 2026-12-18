<?php

namespace App\Support;

/**
 * Aturan tunggal untuk penulisan nama pengguna.
 *
 * Format yang diinginkan: nama murni, tanpa gelar/sapaan/jabatan,
 * huruf kapital hanya di awal tiap kata. Contoh: "Ahmad Fauzi".
 *
 * Dipakai oleh: registrasi guru, tambah/edit pengguna (admin),
 * edit profil, model User, dan perintah `users:rapikan-nama`.
 */
class NamaOrang
{
    /** Gelar & sapaan yang aman dikenali sebagai gelar (tanpa titik/koma, huruf kecil). */
    private const GELAR = [
        // sapaan
        'bpk', 'bapak', 'ibu', 'sdr', 'sdri',
        // gelar depan
        'dr', 'drs', 'dra', 'prof', 'hj', 'kh', 'ustadz', 'ustadzah', 'ustad',
        // gelar belakang (varian dengan titik, mis. S.Pd -> spd)
        'spd', 'mpd', 'skom', 'mkom', 'ssi', 'msi', 'sag', 'sos', 'ssos', 'shum', 'spsi', 'mpsi',
        'skep', 'sfarm', 'sh', 'mh', 'se', 'me', 'mm', 'ma', 'st', 'mt', 'sip', 'ssn',
        'spdi', 'spdsd', 'spdgr', 'mpdi', 'mpdsd', 'mpd', 'gr', 'ns', 'apt', 'ir', 'sd', 'sstpar',
        'amd', 'amdkom', 'amdpd', 'msc', 'phd', 'mba', 'bsc', 'ba', 'bed', 'med',
    ];

    /**
     * Gelar pendek yang bisa saja bagian dari nama asli ("Ma", "Se", "Ir", ...).
     * Hanya dianggap gelar bila ditulis dengan titik, atau KAPITAL padahal sisa nama tidak kapital semua.
     */
    private const GELAR_AMBIGU = [
        'se', 'me', 'mm', 'ma', 'st', 'mt', 'sh', 'mh', 'gr', 'ns', 'apt', 'ir', 'sd', 'ba', 'bed', 'med',
        'sos', 'sip',
    ];

    /** Sapaan: bila muncul sebagai kata PERTAMA, selalu dianggap sapaan. */
    private const SAPAAN_DEPAN = ['bpk', 'bapak', 'pak', 'ibu', 'bu', 'sdr', 'sdri', 'tn', 'ny', 'nn', 'mr', 'mrs', 'ms', 'ust', 'ustadz', 'ustadzah', 'ustad'];

    /** Kata jabatan/peran yang bukan bagian dari nama orang. */
    private const KATA_JABATAN = [
        'guru', 'tik', 'staff', 'staf', 'wali', 'admin', 'administrator', 'petugas', 'sarpras',
        'kepala', 'wakil', 'operator', 'pengguna', 'user', 'tes', 'test', 'sekolah', 'kelas',
    ];

    /**
     * Rapikan huruf & spasi saja: "  AHMAD   fauzi " -> "Ahmad Fauzi".
     * Tidak menghapus gelar (itu ditolak lewat validasi agar pengguna sadar).
     */
    public static function normalize(?string $nama): ?string
    {
        if ($nama === null) {
            return null;
        }

        $nama = preg_replace('/\s+/u', ' ', trim($nama));
        if ($nama === '') {
            return '';
        }

        // Huruf kapital hanya di awal kata (juga setelah tanda hubung). Apostrof tidak memicu kapital: "Ma'ruf".
        $nama = mb_convert_case(mb_strtolower($nama, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');

        return $nama;
    }

    /** Apakah satu kata (mentah) adalah gelar/sapaan? Dipakai oleh cekKesalahan() dan bersihkan(). */
    private static function tokenGelar(string $mentah, int $i, bool $semuaKapital): bool
    {
        $punyaTitik = str_contains($mentah, '.');
        $bersih = mb_strtolower(str_replace(['.', '’', "'"], '', $mentah), 'UTF-8');
        $kapitalSemua = mb_strlen($bersih) > 1
            && $mentah === mb_strtoupper($mentah, 'UTF-8')
            && !$semuaKapital;

        // "H." / "Hj." di depan nama = gelar haji ("M." tetap dianggap Muhammad)
        if ($i === 0 && $punyaTitik && in_array($bersih, ['h', 'hj', 'kh'], true)) {
            return true;
        }
        if ($i === 0 && in_array($bersih, self::SAPAAN_DEPAN, true)) {
            return true;
        }
        if (!in_array($bersih, array_map('strtolower', self::GELAR), true)) {
            return false;
        }

        $ambigu = in_array($bersih, self::GELAR_AMBIGU, true);

        return !$ambigu || $punyaTitik || $kapitalSemua;
    }

    /**
     * Buang gelar/sapaan dari nama LAMA lalu rapikan hurufnya.
     * "Deny Solihin, S.Pd., Gr." -> "Deny Solihin"; "Bpk. Ahmad" -> "Ahmad"; "RAHMAT FAUZAN" -> "Rahmat Fauzan".
     * Jabatan seperti "Guru TIK" TIDAK bisa dibersihkan (nama aslinya tidak diketahui);
     * itu tetap ditandai oleh cekKesalahan().
     */
    public static function bersihkan(?string $nama): ?string
    {
        if ($nama === null) {
            return null;
        }

        $nama = preg_replace('/\s+/u', ' ', trim($nama));
        if ($nama === '') {
            return '';
        }

        // Semua yang ada setelah koma pertama adalah gelar belakang.
        $nama = trim(explode(',', $nama, 2)[0]);
        $semuaKapital = $nama === mb_strtoupper($nama, 'UTF-8');
        $kata = explode(' ', $nama);

        while (count($kata) > 1 && self::tokenGelar($kata[0], 0, $semuaKapital)) {
            array_shift($kata);
        }
        while (count($kata) > 1 && self::tokenGelar($kata[count($kata) - 1], count($kata) - 1, $semuaKapital)) {
            array_pop($kata);
        }

        // Titik sisa di ujung kata nama biasa ("Fadilah." -> "Fadilah"); inisial ("H.") dibiarkan.
        foreach ($kata as $i => $k) {
            if (preg_match('/^\p{L}{3,}\.+$/u', $k)) {
                $kata[$i] = rtrim($k, '.');
            }
        }

        return self::normalize(implode(' ', $kata));
    }

    /**
     * Kembalikan pesan error bila nama tidak "murni", atau null bila sudah benar.
     * $nama sebaiknya nilai mentah dari form (sebelum normalize) supaya heuristik KAPITAL bekerja.
     */
    public static function cekKesalahan(?string $nama): ?string
    {
        $nama = trim((string) $nama);
        if ($nama === '') {
            return null; // 'required' yang menangani
        }

        // Hanya huruf, spasi, titik, koma, apostrof, dan tanda hubung yang boleh masuk dulu.
        if (preg_match('/\d/u', $nama)) {
            return 'Nama tidak boleh mengandung angka.';
        }
        if (preg_match('/[^\p{L}\s.,\'’\-]/u', $nama)) {
            return 'Nama hanya boleh berisi huruf, tanpa simbol.';
        }

        // Gelar dengan koma / titik: "Ahmad Fauzi, S.Pd" atau "Bpk. Ahmad"
        if (str_contains($nama, ',')) {
            return 'Tulis nama saja, tanpa gelar. Hapus bagian setelah koma (contoh gelar: S.Pd, M.Pd).';
        }

        $semuaKapital = $nama === mb_strtoupper($nama, 'UTF-8');
        $token = preg_split('/\s+/u', $nama);

        foreach ($token as $i => $mentah) {
            if (self::tokenGelar($mentah, $i, $semuaKapital)) {
                return 'Tulis nama saja, tanpa gelar atau sapaan (ditemukan: "' . $mentah . '").';
            }
        }

        // Titik di tengah kata (S.Pd, M.Kom) hampir pasti gelar.
        if (preg_match('/\p{L}\.\p{L}/u', $nama)) {
            return 'Tulis nama saja, tanpa gelar (mis. S.Pd, M.Pd). Hapus singkatan bertitik.';
        }

        foreach ($token as $mentah) {
            $bersih = mb_strtolower(trim($mentah, '.,\'’-'), 'UTF-8');
            if (in_array($bersih, self::KATA_JABATAN, true)) {
                return 'Isi dengan nama orang, bukan jabatan atau mata pelajaran (ditemukan: "' . $mentah . '").';
            }
        }

        if (mb_strlen(preg_replace('/[^\p{L}]/u', '', $nama)) < 3) {
            return 'Nama terlalu pendek.';
        }

        return null;
    }
}
