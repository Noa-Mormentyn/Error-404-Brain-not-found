# Image officielle PHP + Apache
FROM php:8.3-apache

# Copie de la page du musée à la racine du site
COPY index.php catalogue.php produit.php /var/www/html/
# Cyber Escape Challenge (relique piégée)
COPY api.php cyberescape.js cyberescape.css /var/www/html/
COPY data/ /var/www/html/data/

# Extension intl : api.php s'en sert pour ignorer les accents dans les réponses (é -> e)
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev \
    && docker-php-ext-install intl \
    && rm -rf /var/lib/apt/lists/*

# Droits de lecture pour Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80