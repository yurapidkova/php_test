FROM php:8.2-fpm-alpine

RUN apk add --no-cache \
    icu-dev \
    libzip-dev \
    postgresql-dev

RUN docker-php-ext-install \
    intl \
    pdo_pgsql \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/symfony

COPY . .
#RUN chown -R www-data:www-data /var/www/symfony/var
