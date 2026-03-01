FROM php:8.2-apache

# Enable Apache mod_rewrite
RUN a2enmod rewrite headers

# System deps
RUN apt-get update && apt-get install -y \
    curl \
    git \
    zip \
    unzip \
    libpng-dev \
    libzip-dev \
    libonig-dev \
    nodejs \
    npm \
    --no-install-recommends && rm -rf /var/lib/apt/lists/*

# PHP extensions needed by Laravel
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    zip \
    gd \
    pcntl \
    exif

# Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Increase PHP Upload Limits
RUN echo "upload_max_filesize=10M\npost_max_size=12M" > /usr/local/etc/php/conf.d/uploads.ini

# Apache document root → Laravel public/
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copy everything
COPY . .

# Create required directories Laravel needs at build time
RUN mkdir -p storage/app/public \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    bootstrap/cache

# Install PHP dependencies (ignore platform requirements on Docker)
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-dev \
    --no-scripts \
    --optimize-autoloader \
    --no-interaction \
    --ignore-platform-reqs

# Build frontend assets
RUN npm install && npm run build

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache

COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
