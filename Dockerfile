FROM php:8.2-apache

RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html/

RUN docker-php-ext-install pgsql pdo_pgsql

RUN chown -R www-data:www-data /var/www/html/uploads

EXPOSE 80
