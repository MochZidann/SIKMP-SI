#!/bin/bash
set -e

echo "=== [STARTUP] Laravel Boot Sequence ==="

# 1. Generate APP_KEY jika belum ada
if [ -z "$APP_KEY" ]; then
    echo "[1/6] Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "[1/6] APP_KEY sudah ada. Skip."
fi

# 2. Jalankan migrasi database (buat semua tabel otomatis)
echo "[2/6] Running migrations..."
php artisan migrate --force --no-interaction

# 3. Storage symlink
echo "[3/6] Storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# 4. Cache config & routes untuk performa
echo "[4/6] Caching config & routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Fix permissions
echo "[5/6] Fixing permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# 6. Start PHP-FPM di background, lalu Nginx di foreground
echo "[6/6] Starting PHP-FPM + Nginx..."
php-fpm -D
nginx -g "daemon off;"
