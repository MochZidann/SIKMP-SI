#!/bin/bash
set -e

echo "=== [STARTUP] Laravel Boot Sequence ==="

# Buat socket directory untuk PHP-FPM
mkdir -p /var/run/php
chown -R www-data:www-data /var/run/php

# 1. Validate or Generate APP_KEY
echo "[1/6] Checking APP_KEY..."
VALID_KEY=$(php -r "
    \$key = getenv('APP_KEY');
    if (!\$key) {
        exit(1);
    }
    if (strpos(\$key, 'base64:') === 0) {
        \$key = base64_decode(substr(\$key, 7));
    }
    if (strlen(\$key) === 32) {
        exit(0);
    }
    exit(1);
" 2>/dev/null && echo "VALID" || echo "INVALID")

if [ "$VALID_KEY" = "INVALID" ]; then
    echo "APP_KEY is missing or invalid. Generating a new valid key..."
    NEW_KEY=$(php artisan key:generate --show --no-interaction)
    export APP_KEY="$NEW_KEY"
    echo "=========================================================="
    echo "ATTENTION: A new APP_KEY has been generated for this boot:"
    echo "$NEW_KEY"
    echo "To make this permanent, please copy-paste it into your"
    echo "Railway Dashboard > Variables tab under APP_KEY"
    echo "=========================================================="
else
    echo "APP_KEY is valid. Skip."
fi

# 2. Migrasi database
echo "[2/6] Checking database connection..."
for i in $(seq 1 30); do
    if php -r "require 'vendor/autoload.php'; \$app = require_once 'bootstrap/app.php'; \$kernel = \$app->make('Illuminate\Contracts\Console\Kernel'); \$kernel->bootstrap(); try { \Illuminate\Support\Facades\DB::connection()->getPdo(); exit(0); } catch (\Exception \$e) { exit(1); }" 2>/dev/null; then
        echo "Database connection established!"
        break
    fi
    echo "Database not ready yet, retrying in 2 seconds... ($i/30)"
    sleep 2
done

echo "Running migrations..."
php artisan migrate --force --no-interaction

# 3. Storage symlink
echo "[3/6] Storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# 4. Cache
echo "[4/6] Caching config & routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Permissions
echo "[5/6] Fixing permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# 6. Start PHP-FPM dulu, tunggu socket siap, baru nginx
echo "[6/6] Starting PHP-FPM + Nginx..."
php-fpm -D

# Tunggu sampai PHP-FPM siap menerima koneksi di port 9000 (max 10 detik)
for i in $(seq 1 10); do
    if php -r "@fsockopen('127.0.0.1', 9000) ? exit(0) : exit(1);" 2>/dev/null; then
        echo "PHP-FPM is ready on port 9000!"
        break
    fi
    echo "Waiting for PHP-FPM... ($i/10)"
    sleep 1
done

# Set default port to 80 jika PORT environment variable tidak diset oleh Railway
export PORT=${PORT:-80}

# Ganti port 80 ke dynamic PORT di konfigurasi Nginx agar Railway bisa melakukan routing & passing health check
sed -i "s/listen 80/listen ${PORT}/g" /etc/nginx/conf.d/default.conf
sed -i "s/listen \[::\]:80/listen \[::\]:${PORT}/g" /etc/nginx/conf.d/default.conf

# Jika PORT bukan 80, tambahkan juga port 80 sebagai fallback listener (menghindari 502 jika Railway Edge Proxy memakai port 80)
if [ "${PORT}" != "80" ]; then
    sed -i "/listen ${PORT} default_server;/a \    listen 80;\n    listen [::]:80;" /etc/nginx/conf.d/default.conf
fi

# Hapus default config Nginx bawaan jika ada untuk menghindari konflik default server
rm -f /etc/nginx/sites-enabled/default /etc/nginx/sites-available/default 2>/dev/null || true
rm -f /etc/nginx/sites-enabled/* /etc/nginx/sites-available/* 2>/dev/null || true

# Nonaktifkan include sites-enabled di nginx.conf secara total untuk mencegah konflik default server
if [ -f /etc/nginx/nginx.conf ]; then
    sed -i '/sites-enabled/s/^/#/' /etc/nginx/nginx.conf
    # Ubah user nginx ke root agar tidak ada isu permission ke stdout/stderr dan socket
    sed -i 's/user www-data;/user root;/g' /etc/nginx/nginx.conf
    sed -i 's/user nginx;/user root;/g' /etc/nginx/nginx.conf
fi

# Pastikan nginx config valid sebelum start
echo "=== ACTIVE NGINX CONFIG ==="
cat /etc/nginx/conf.d/default.conf
echo "==========================="
nginx -t

# Start nginx di foreground
exec nginx -g "daemon off;"
