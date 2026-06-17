# 1. Gunakan PHP 8.3
FROM php:8.3-apache

# 2. Install dependencies & Node.js (digabung biar efisien)
RUN apt-get update && apt-get install -y \
    libzip-dev libpng-dev zip unzip git \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install zip pdo_mysql gd \
    && rm -rf /var/lib/apt/lists/*

# 3. Setup Working Directory
WORKDIR /var/www/html

# 4. Copy file untuk Composer & Install
COPY composer.json composer.lock ./
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 5. Copy file untuk NPM & Build Frontend
COPY package.json package-lock.json ./
RUN npm install && npm run build

# 6. Copy seluruh source code project
COPY . .

# 7. Setting permission & Apache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

# Expose port 80
EXPOSE 80