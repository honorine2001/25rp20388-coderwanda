# Dockerfile
FROM php:8.0-apache

# install mysqli extension
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# copy source files to apache web root
COPY src/ /var/www/html/

# set working dir
WORKDIR /var/www/html
