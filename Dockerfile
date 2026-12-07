FROM node:20-alpine AS assets

WORKDIR /app

COPY package.json webpack.mix.js tailwind.config.js ./
COPY resources ./resources

RUN npm install --no-audit --no-fund \
    && npm run production

FROM composer:2 AS dependencies

WORKDIR /app

COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-req=php

FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev \
    && docker-php-ext-install pdo_mysql bcmath zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

COPY --from=dependencies /app ./
COPY --from=assets /app/public/ ./public/
COPY docker/entrypoint.sh /usr/local/bin/cargotrace-entrypoint

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel \
    && chmod +x /usr/local/bin/cargotrace-entrypoint \
    && chown -R www-data:www-data storage bootstrap/cache

ENTRYPOINT ["cargotrace-entrypoint"]
