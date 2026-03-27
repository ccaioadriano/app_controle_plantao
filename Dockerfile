# Stage 1: Install PHP dependencies
FROM composer:2 AS composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --ignore-platform-reqs

COPY . .
RUN composer dump-autoload --optimize --classmap-authoritative

# Stage 2: Build frontend assets
FROM node:20-alpine AS node

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY --from=composer /app .
RUN npm run build

# Stage 3: Production runtime
FROM php:8.4-fpm-alpine AS runtime

RUN apk add --no-cache \
        sqlite-dev \
    && docker-php-ext-install \
        pdo_sqlite \
        bcmath \
        pcntl \
    && apk del sqlite-dev \
    && apk add --no-cache sqlite-libs

WORKDIR /var/www/html

# Copy application with vendor dependencies
COPY --from=composer /app .

# Copy built frontend assets
COPY --from=node /app/public/build public/build

# Seed public directory for shared volume with nginx
RUN cp -a public /opt/laravel-public-seed

# Prepare directories and permissions
RUN mkdir -p storage/framework/sessions \
             storage/framework/views \
             storage/framework/cache/data \
             storage/logs \
             database \
    && chown -R www-data:www-data storage bootstrap/cache database

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
