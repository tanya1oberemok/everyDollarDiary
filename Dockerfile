FROM php:8.2-fpm

# Встановлення системних пакетів та PHP-розширень
RUN apt-get update && apt-get install -y \
    curl git unzip nano sqlite3 libsqlite3-dev libzip-dev \
    libpng-dev libjpeg-dev libonig-dev libxml2-dev libpq-dev \
    libicu-dev iputils-ping gnupg libgmp-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd zip intl gmp \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP налаштування
COPY php.ini /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www

COPY . .

# PHP-залежності (тільки бекенд)
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Права
RUN mkdir -p storage/framework/{cache,sessions,views} bootstrap/cache \
    && chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
