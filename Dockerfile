FROM php:8.4-cli-alpine

ENV APP_ROOT=/app \
    PORT=8000 \
    COMPOSER_ALLOW_SUPERUSER=1 \
    PHP_CLI_SERVER_WORKERS=4

RUN apk add --no-cache \
        git \
        unzip \
        sqlite-dev \
        oniguruma-dev \
        libxml2-dev \
        libzip-dev \
        $PHPIZE_DEPS \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring xml zip pcntl \
    && apk del $PHPIZE_DEPS

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install dependencies first for better layer caching
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .

# Run composer scripts now that artisan and app/ are present
RUN APP_KEY="base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=" \
    composer dump-autoload --optimize --no-interaction

RUN mkdir -p /data \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache /data \
    && chmod +x railway/start.sh

EXPOSE 8000

CMD ["/app/railway/start.sh"]
