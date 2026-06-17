#!/bin/bash
set -e

echo "=== [STARTUP] Laravel Boot Sequence ==="

# 1. Generate APP_KEY if not set
if [ -z "$APP_KEY" ]; then
    echo "[1/6] Generating APP_KEY..."
    php artisan key:generate --force
else
    echo "[1/6] APP_KEY already set. Skipping."
fi

# 2. Run database migrations
echo "[2/6] Running migrations..."
php artisan migrate --force --no-interaction

# 3. Create storage symlink (public/storage -> storage/app/public)
echo "[3/6] Creating storage symlink..."
php artisan storage:link --force 2>/dev/null || true

# 4. Clear & cache config for production
echo "[4/6] Caching config & routes..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Fix permissions (in case volumes mounted)
echo "[5/6] Fixing permissions..."
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

# 6. Start Apache
echo "[6/6] Starting Apache..."
exec apache2-foreground
