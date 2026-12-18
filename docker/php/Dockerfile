FROM php:8.3-fpm-alpine

RUN apk add --no-cache msmtp libpng-dev libjpeg-turbo-dev postgresql-dev

RUN docker-php-ext-configure gd --with-jpeg

RUN docker-php-ext-install gd pdo_pgsql

COPY php.ini /usr/local/etc/php/conf.d/camagru.ini

COPY www.conf /usr/local/etc/php-fpm.d/zz-camagru.conf

COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
