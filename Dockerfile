# Use PHP 8.4 with an Apache web server
FROM php:8.4-apache

# Install required system packages and PHP extensions
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    sqlite3 \
    && docker-php-ext-install pdo_mysql zip gd pcntl

# Enable Apache routing
RUN a2enmod rewrite

# Point to the subfolder where your code actually lives
ENV APACHE_DOCUMENT_ROOT /var/www/html/vtu-platform/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copy all files into the container
COPY . /var/www/html

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html/vtu-platform
RUN composer install --no-dev --optimize-autoloader

# 1. FORCE CREATE THE DATABASE FILE (So Laravel stops complaining it's missing)
RUN mkdir -p /var/www/html/vtu-platform/database && \
    touch /var/www/html/vtu-platform/database/database.sqlite

# 2. Fix permissions for storage AND the new database file
RUN chown -R www-data:www-data /var/www/html/vtu-platform/storage /var/www/html/vtu-platform/bootstrap/cache /var/www/html/vtu-platform/database

# 3. MIGRATE FIRST (to create the 'cache' table), THEN clear caches
RUN php artisan migrate --force && \
    php artisan config:clear && \
    php artisan cache:clear

# Expose port 80
EXPOSE 80