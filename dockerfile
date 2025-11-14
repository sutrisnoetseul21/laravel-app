# Stage 1: Build assets dengan Node
FROM node:20-alpine as build-assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: PHP + Composer + Copy build
FROM php:8.3-fpm

# Install dependensi PHP
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev && \
    docker-php-ext-install zip pdo pdo_mysql gd

WORKDIR /var/www/html

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .
RUN composer install --no-dev --optimize-autoloader

# Copy hasil build Vite
COPY --from=build-assets /app/public/build ./public/build
COPY --from=build-assets /app/resources ./resources

RUN chown -R www-data:www-data /var/www/html
