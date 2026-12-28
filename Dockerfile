FROM php:8.2-apache

# MySQL driver for PDO
RUN docker-php-ext-install pdo_mysql

# Copy the application into Apache's web root
COPY . /var/www/html/

EXPOSE 80
