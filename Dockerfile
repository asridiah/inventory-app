FROM php:8.2-cli

# Install dependencies
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        curl \
        zip \
        libpq-dev \
        libzip-dev \
        ca-certificates \
    && docker-php-ext-install pdo pdo_pgsql pgsql \
    && pecl install xdebug || true \
    && docker-php-ext-enable xdebug || true \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

# Copy project
COPY . .

# Install composer dependencies
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Fix permission
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Jalankan Laravel server
CMD php artisan serve --host=0.0.0.0 --port=80