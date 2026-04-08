FROM php:8.2-apache

# Install php extensions for mariadb
RUN docker-php-ext-install pdo pdo_mysql

# Update and upgrade packages
RUN apt-get update && apt-get upgrade -y

# Enable apache mod_rewrite module (to redirect to index.php)
RUN a2enmod rewrite

# Define the document root to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
# Update the apache configuration to use the new document root (using sed to replace the default document root with the new one)
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf
RUN sed -i '/<Directory ${APACHE_DOCUMENT_ROOT}>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copy our src/ and public/ folders to the container
COPY src/ /var/www/html/src/
COPY public/ /var/www/html/public/

# Crete the directory that will contain the uploaded images and set permissions for the apache user 'www-data' to access
RUN mkdir -p "/var/www/html/public/img/games"
RUN chown -R www-data:www-data /var/www/html/public/img/games

EXPOSE 80

