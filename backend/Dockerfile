FROM php:8.2-apache
COPY docker/php-upload.ini /usr/local/etc/php/conf.d/php-upload.ini
COPY src/ /var/www/html
RUN docker-php-ext-install pdo pdo_mysql mysqli
