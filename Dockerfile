# ============================================================
# Stage 1: Build frontend assets
# ============================================================
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --silent
COPY . .
RUN npm run build

# ============================================================
# Stage 2: PHP-FPM + Nginx (NO Apache = NO MPM conflict)
# ============================================================
FROM php:8.3-fpm

# ----- System dependencies -----
RUN apt-get update && apt-get install -y \
        nginx \
        libzip-dev libpng-dev libjpeg-dev libwebp-dev \
        zip unzip git curl \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install zip pdo_mysql gd opcache \
    && rm -rf /var/lib/apt/lists/*

# ----- Composer -----
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ----- Working directory -----
WORKDIR /var/www/html

# ----- Install PHP dependencies -----
COPY composer.json composer.lock ./
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --no-progress

# ----- Copy application source -----
COPY . .

# ----- Copy compiled frontend assets -----
COPY --from=frontend /app/public/build ./public/build

# ----- Run Composer post-install scripts -----
RUN composer run-script post-autoload-dump

# ----- Storage directories -----
RUN mkdir -p storage/framework/{sessions,views,cache} \
             storage/logs \
             bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ----- Nginx config -----
# Hapus default config lama, copy ke conf.d (lebih reliable di Docker)
RUN rm -f /etc/nginx/sites-enabled/default /etc/nginx/sites-available/default
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf

# Redirect Nginx logs to stdout/stderr for Railway console capturing
RUN ln -sf /dev/stdout /var/log/nginx/access.log && ln -sf /dev/stderr /var/log/nginx/error.log


# ----- PHP-FPM config -----
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

# ----- PHP OPcache -----
COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# ----- Startup script -----
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 80

CMD ["/usr/local/bin/start.sh"]