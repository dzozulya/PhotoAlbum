FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git unzip curl \
    libzip-dev libicu-dev \
 && docker-php-ext-install pdo pdo_mysql intl zip opcache \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# В dev код монтируется volume-ом, поэтому COPY проекта не нужно.
# Но можно прогреть зависимости: composer будет работать внутри контейнера.
RUN mkdir -p /app/runtime /app/web/assets \
 && chown -R www-data:www-data /app/runtime /app/web/assets \
 && chmod -R 775 /app/runtime /app/web/assets

USER www-data
CMD ["php-fpm"]