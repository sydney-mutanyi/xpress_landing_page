# ============================================================
# Stage 1 — Build front-end assets
# ============================================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# ============================================================
# Stage 2 — Production PHP image
# ============================================================
FROM php:8.3-fpm-alpine AS app

# Install system deps needed by Laravel + SQLite
RUN apk add --no-cache \
        sqlite-dev \
        icu-dev \
        libzip-dev \
        oniguruma-dev \
        nginx \
        supervisor \
    && docker-php-ext-install \
        pdo_sqlite \
        pdo_mysql \
        intl \
        zip \
        mbstring \
        bcmath \
        opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files and install PHP deps (no dev)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy the rest of the application
COPY . .

# Copy built front-end assets from stage 1
COPY --from=frontend /app/public/build ./public/build

# Finish composer setup
RUN composer dump-autoload --optimize \
    && php artisan package:discover --ansi

# Ensure SQLite database file exists
RUN mkdir -p database \
    && touch database/database.sqlite

# Storage & cache directories with correct permissions
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Nginx config
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

# Supervisor config (runs both nginx + php-fpm)
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# PHP production settings
COPY docker/php.ini /usr/local/etc/php/conf.d/99-production.ini

# Entrypoint script
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
