FROM composer:2@sha256:5946476338742b200bb9ff88f8be56275ddae4b3949c72305cb0dbf10cfcb760 AS composer

FROM php:8.5-cli@sha256:58b996c35ce0511cdbaa1fc0476a194fd0221097d721ff7df5af0b6f1a3d0202

RUN apt-get update \
    && apt-get install --no-install-recommends -y libicu-dev libpq-dev libzip-dev unzip \
    && docker-php-ext-install intl pdo_pgsql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress --no-scripts
COPY . .
RUN cp .env.example .env \
    && composer dump-autoload --optimize --no-interaction \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/testing storage/framework/views \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
EXPOSE 8000
HEALTHCHECK --interval=10s --timeout=3s --retries=6 CMD php artisan --version >/dev/null || exit 1
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
