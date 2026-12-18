# ==========================================
# TAHAP 1 - BUILD FRONTEND DENGAN NODE.JS
# ==========================================

FROM node:22-alpine AS assets

WORKDIR /app

# Menyalin konfigurasi dependency frontend
COPY package.json package-lock.json ./

# Menginstal dependency frontend
RUN npm ci

# Menyalin source code
COPY . .

# Build CSS dan JavaScript menggunakan Vite
RUN npm run build


# ==========================================
# TAHAP 2 - MENYIAPKAN APLIKASI LARAVEL
# ==========================================

FROM php:8.2-apache

# Menginstal dependency dan ekstensi PHP
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
    && docker-php-ext-install \
        pdo_mysql \
        bcmath \
        zip \
    && rm -rf /var/lib/apt/lists/*


# ==========================================
# KONFIGURASI PHP PRODUCTION
# ==========================================

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && { \
        echo 'upload_max_filesize=5M'; \
        echo 'post_max_size=50M'; \
    } > "$PHP_INI_DIR/conf.d/uploads.ini"


# ==========================================
# KONFIGURASI APACHE
# ==========================================

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Mengarahkan Apache ke folder public Laravel
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
        /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' \
        /etc/apache2/apache2.conf \
        /etc/apache2/conf-available/*.conf \
    && a2enmod rewrite


# ==========================================
# INSTALASI COMPOSER
# ==========================================

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Menyalin konfigurasi Composer
COPY composer.json composer.lock ./

# Menginstal dependency production
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction


# ==========================================
# MENYALIN SOURCE CODE LARAVEL
# ==========================================

COPY . .

# Menyalin hasil build frontend dari tahap pertama
COPY --from=assets /app/public/build ./public/build


# ==========================================
# FINALISASI APLIKASI
# ==========================================

RUN composer dump-autoload --optimize --no-dev \
    && php artisan storage:link \
    && chown -R www-data:www-data storage bootstrap/cache

# Port Apache
EXPOSE 80

# Menjalankan Apache
CMD ["apache2-foreground"]