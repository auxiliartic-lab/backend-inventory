# inventory-api - Desarrollo (código montado por volumen)
# Build: desde carpeta del frontend con context: C:/xampp/htdocs/inventory-api

FROM php:8.2-cli-alpine

# Dependencias para Laravel + extensión MySQL
RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev \
    libpq-dev \
    icu-dev \
    oniguruma-dev \
    linux-headers \
    $PHPIZE_DEPS \
    && docker-php-ext-configure intl \
    && docker-php-ext-install -j$(nproc) \
        pcntl \
        zip \
        intl \
        opcache \
        pdo_mysql \
        mysqli \
    && docker-php-ext-enable opcache

# Opcache desactivado en desarrollo para que los cambios se reflejen al guardar
RUN echo "opcache.enable=0" >> /usr/local/etc/php/conf.d/opcache.ini

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

# Solo instalar dependencias en build (el código se monta por volumen en runtime)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize

EXPOSE 8000

# Con volumen montado: instalar deps al arrancar (por si el host no tiene vendor) y servir.
# PHP lee archivos en cada request, así que los cambios en código se reflejan al guardar.
CMD ["sh", "-c", "composer install --no-dev --no-interaction 2>/dev/null || true && php artisan serve --host=0.0.0.0 --port=8000"]
