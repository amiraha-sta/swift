FROM composer:2.0 as build
COPY . /app/
RUN apt-get update && \
    apt-get install vim libldap-common libldap2-dev -y && \
    docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ && \
    docker-php-ext-install ldap pdo pdo_mysql && \
    composer update && composer install --prefer-dist --optimize-autoloader --no-interaction

FROM php:8.0-apache-buster as production

ENV APP_ENV=development
ENV APP_DEBUG=true

RUN apt-get update && \
    apt-get install vim libldap-common libldap2-dev -y && \
    docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ && \
    docker-php-ext-install ldap pdo pdo_mysql && \
    docker-php-ext-configure pcntl --enable-pcntl
#COPY docker/php/conf.d/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

COPY --from=build /app /var/www/html
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
COPY .env.prod /var/www/html/.env

RUN php artisan config:cache && \
    php artisan route:cache && \
    chmod 777 -R /var/www/html/storage/ && \
    chown -R www-data:www-data /var/www/ && \
    a2enmod rewrite