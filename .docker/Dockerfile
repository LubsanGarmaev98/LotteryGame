FROM php:8.4-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
        libicu-dev \
        libpq-dev \
        libzip-dev \
    && rm -rf /var/lib/apt/lists/* \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && docker-php-ext-install -j$(nproc) \
        intl \
        zip \
        pgsql \
        pdo_pgsql \
        exif \
        sockets \
        bcmath

# Install Composer (современный официальный и быстрый способ без curl)
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer
