# Optimasi server (jalankan di server, bukan di laptop)

Setelah menimpa file proyek:

    cd /path/ke/proyek          # folder yang berisi artisan
    php artisan migrate --force # menambah 2 indeks untuk polling chat
    php artisan optimize        # cache config + route + view

Setiap kali selesai deploy / mengubah .env, ulangi `php artisan optimize`.
Kalau ingin membatalkan cache: `php artisan optimize:clear`.

## .env di server (cek nilainya)
    APP_ENV=production
    APP_DEBUG=false
    LOG_LEVEL=warning
    CACHE_STORE=file        # bukan database: cache tidak membebani MySQL
    # SESSION_DRIVER biarkan database (aman untuk banyak request bersamaan)

Setelah mengubah .env: `php artisan config:clear && php artisan optimize`.

## PHP-FPM (/etc/php/8.4/fpm/pool.d/www.conf), untuk RAM 4 GB
    pm = dynamic
    pm.max_children = 12
    pm.start_servers = 4
    pm.min_spare_servers = 3
    pm.max_spare_servers = 6
    pm.max_requests = 500

    sudo systemctl reload php8.4-fpm

## OPcache (/etc/php/8.4/fpm/conf.d/10-opcache.ini)
    opcache.enable=1
    opcache.memory_consumption=128
    opcache.max_accelerated_files=10000
    opcache.validate_timestamps=1
    opcache.revalidate_freq=60

## Matikan PHP 8.3-FPM yang tidak dipakai nginx
    sudo systemctl disable --now php8.3-fpm

## Cache file statis di nginx (tambahkan di blok server)
    location ^~ /vendor/ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
    location ~* \.(css|js|woff2?|png|jpg|svg)$ {
        expires 7d;
        add_header Cache-Control "public";
    }
Lalu: `sudo nginx -t && sudo systemctl reload nginx`
