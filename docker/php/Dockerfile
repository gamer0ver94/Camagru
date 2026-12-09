# Official PHP 8.3 image, FPM version (nginx sends it the PHP requests), small Alpine Linux
FROM php:8.3-fpm-alpine

# Install system packages:
#   msmtp          -> sends the emails for PHP's mail()
#   libpng-dev     -> PNG support for GD
#   libjpeg-turbo-dev -> JPEG support for GD
#   postgresql-dev -> lets PHP talk to PostgreSQL
RUN apk add --no-cache msmtp libpng-dev libjpeg-turbo-dev postgresql-dev

# Turn on JPEG in GD (PNG is on by default)
RUN docker-php-ext-configure gd --with-jpeg

# Install the PHP extensions: GD (merge images) and PDO for PostgreSQL (database)
RUN docker-php-ext-install gd pdo_pgsql

# Our PHP settings
COPY php.ini /usr/local/etc/php/conf.d/camagru.ini

# Our PHP-FPM settings ("zz" so it loads last and wins over the defaults)
COPY www.conf /usr/local/etc/php-fpm.d/zz-camagru.conf

# Startup script, made executable
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Folder where our code (./src) is mounted
WORKDIR /var/www/html

# On start: run entrypoint.sh, which then runs php-fpm
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
