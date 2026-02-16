
FROM php:8.4-fpm

# ---------- System packages ----------
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        intl \
        zip \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# ---------- OPcache ----------
RUN { \
    echo "opcache.enable=1"; \
    echo "opcache.memory_consumption=128"; \
    echo "opcache.interned_strings_buffer=8"; \
    echo "opcache.max_accelerated_files=10000"; \
    echo "opcache.validate_timestamps=1"; \
} > /usr/local/etc/php/conf.d/opcache.ini

# ---------- Install Composer ----------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ---------- Working directory ----------
WORKDIR /app

# ---------- Copy project ----------
COPY . /app

# ---------- Install dependencies ----------
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# ---------- Fix Yii permissions ----------
RUN mkdir -p /app/runtime /app/web/assets \
    && chown -R www-data:www-data /app \
    && chmod -R 775 /app/runtime /app/web/assets


USER www-data

CMD ["php-fpm"]
