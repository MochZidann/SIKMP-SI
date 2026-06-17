# 1. Gunakan PHP 8.3
FROM php:8.3-apache

# 2. Install dependencies & Node.js
RUN apt-get update && apt-get install -y \
    libzip-dev libpng-dev zip unzip git \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install zip pdo_mysql gd \
    && rm -rf /var/lib/apt/lists/*

# 3. Setup Working Directory
WORKDIR /var/www/html

# 4. Copy file untuk Composer DULU
COPY composer.json composer.lock ./
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# PENTING: Tambahkan --no-scripts agar artisan TIDAK dipanggil dulu
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 5. BARU copy seluruh source code project (di sini file artisan bakal masuk)
COPY . .

# 6. Sekarang baru jalankan script artisan secara manual
RUN php artisan package:discover --ansi

# 7. Build Frontend
COPY package.json package-lock.json ./
RUN npm install && npm run build

# ... (setelah bagian NPM build)

# FIX MPM CONFLICT
RUN a2dismod mpm_event mpm_worker && a2enmod mpm_prefork

# Permission & Apache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

EXPOSE 80

# Pastikan Apache jalan di foreground
CMD ["apache2-foreground"]