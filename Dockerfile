FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Copy existing application directory contents
COPY ./sistema_facturacion /var/www

# Copy existing application directory permissions
COPY --chown=www-data:www-data ./sistema_facturacion /var/www

# Create temporary directory with proper permissions
RUN mkdir -p /tmp/laravel && chmod 1777 /tmp/laravel && chown www-data:www-data /tmp/laravel

# Set PHP to use /tmp/laravel as temporary directory
RUN echo "sys_temp_dir = /tmp/laravel" >> /usr/local/etc/php/conf.d/docker-php.ini && \
    echo "upload_tmp_dir = /tmp/laravel" >> /usr/local/etc/php/conf.d/docker-php.ini && \
    echo "session.save_path = /tmp/laravel" >> /usr/local/etc/php/conf.d/docker-php.ini

# Make storage directories writable by everyone (needed for PHP to write compiled views)
RUN chmod -R 777 /var/www/storage /var/www/bootstrap/cache

# Change current user to www
USER www-data

# Expose port 9000 and start php-fpm server
EXPOSE 9000
CMD ["php-fpm"]