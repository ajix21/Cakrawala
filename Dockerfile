# ─── Stage 1: PHP dependencies ────────────────────────────────────────────────
FROM composer:2 AS composer-builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# ─── Stage 2: Frontend assets ─────────────────────────────────────────────────
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
# Vendor dibutuhkan agar Tailwind dapat scan Laravel pagination blade views
COPY --from=composer-builder /app/vendor ./vendor
COPY resources/ ./resources/
COPY public/ ./public/
COPY vite.config.js postcss.config.js tailwind.config.js ./
RUN npm run build

# ─── Stage 3: PHP-FPM production image ────────────────────────────────────────
FROM php:8.2-fpm-alpine AS app

RUN apk add --no-cache \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        freetype-dev \
        libxml2-dev \
        oniguruma-dev \
        curl-dev \
        icu-dev \
    && docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mbstring \
        xml \
        bcmath \
        gd \
        curl \
        opcache \
        intl \
        pcntl

RUN { \
        echo "opcache.enable=1"; \
        echo "opcache.memory_consumption=128"; \
        echo "opcache.max_accelerated_files=10000"; \
        echo "opcache.validate_timestamps=0"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www/html

# Salin source code (vendor/ dan public/build/ sudah di-exclude oleh .dockerignore)
COPY --chown=www-data:www-data . .

# Timpa dengan vendor yang sudah di-install dengan benar
COPY --chown=www-data:www-data --from=composer-builder /app/vendor ./vendor

# Timpa dengan Vite assets yang baru di-build
COPY --chown=www-data:www-data --from=node-builder /app/public/build ./public/build

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ─── Stage 4: Nginx image ──────────────────────────────────────────────────────
FROM nginx:alpine AS nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Salin file public dari source (index.php, favicon, robots.txt, dll)
COPY public/ /var/www/html/public/

# Timpa dengan Vite assets yang baru di-build
COPY --from=node-builder /app/public/build /var/www/html/public/build
