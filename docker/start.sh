#!/bin/bash
set -e

echo "=== [STARTUP] Laravel Boot Sequence ==="

# Buat socket directory untuk PHP-FPM
mkdir -p /var/run/php
chown -R www-data:www-data /var/run/php

# 1. Generate APP_KEY jika belum ada
if [ -z "$APP_KEY" ]; then
    echo "[1/6] Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "[1/6] APP_KEY sudah ada. Skip."
fi

# 2. Migrasi database
echo "[2/6] Running migrations..."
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

# Tunggu sampai socket benar-benar ada (max 10 detik)
for i in $(seq 1 10); do
    if [ -S /var/run/php/php8.3-fpm.sock ]; then
        echo "PHP-FPM socket ready!"
        break
    fi
    echo "Waiting for PHP-FPM socket... ($i/10)"
    sleep 1
done

# Pastikan nginx config valid sebelum start
nginx -t

# Start nginx di foreground
exec nginx -g "daemon off;"
