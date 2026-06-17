# 1. Gunakan PHP 8.3
FROM php:8.3-apache

# 2. Install dependencies (termasuk gd untuk olah gambar)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpng-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install zip pdo_mysql gd

# 3. Setup Working Directory
WORKDIR /var/www/html

# 4. Copy composer dulu agar cache lebih efektif
COPY composer.json composer.lock ./
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Install (Jangan Update di Docker)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 6. Copy seluruh file project
COPY . .

# 7. Setting permission & Apache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

# Install Node.js
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Build frontend
COPY . .
RUN npm install && npm run build