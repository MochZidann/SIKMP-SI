# ============================================================
# Stage 1: Build frontend assets
# ============================================================
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ============================================================
# Stage 2: PHP + Apache production image
# ============================================================
FROM php:8.3-apache

# ----- System dependencies -----
RUN apt-get update && apt-get install -y \
    libzip-dev libpng-dev libjpeg-dev libwebp-dev \
    zip unzip git curl \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install zip pdo_mysql gd opcache \
    && rm -rf /var/lib/apt/lists/*

# ----- Fix Apache MPM conflict -----
# Hapus SEMUA symlink mpm dari mods-enabled, baru buat ulang cuma mpm_prefork
# Cara ini lebih reliable daripada a2dismod di Docker
RUN rm -f /etc/apache2/mods-enabled/mpm_*.load \
          /etc/apache2/mods-enabled/mpm_*.conf \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.load \
              /etc/apache2/mods-enabled/mpm_prefork.load \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.conf \
              /etc/apache2/mods-enabled/mpm_prefork.conf \
    && a2enmod rewrite headers

# ----- Apache virtual host config -----
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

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

# ----- Copy compiled frontend assets from stage 1 -----
COPY --from=frontend /app/public/build ./public/build

# ----- Run Composer post-install scripts (package:discover etc.) -----
RUN composer run-script post-autoload-dump

# ----- Storage directory setup -----
RUN mkdir -p storage/framework/{sessions,views,cache} \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ----- PHP OPcache config for production -----
COPY docker/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# ----- Startup script -----
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 80

CMD ["/usr/local/bin/start.sh"]