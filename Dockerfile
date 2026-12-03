# Image officielle PHP + Apache
FROM php:8.3-apache

# Copie de la page du musée à la racine du site
COPY index.php /var/www/html/index.php

# Droits de lecture pour Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
