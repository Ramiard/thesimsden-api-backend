FROM php:8.2-apache

# Install php extensions for mariadb
RUN docker-php-ext-install pdo pdo_mysql

# Update and upgrade packages, install Composer dependencies for JWT authentication, then clean the apt cache to reduce image size
RUN apt update && apt upgrade -y && apt install -y git unzip && apt clean && rm -rf /var/lib/apt/lists/*

# Add Composer(directly from the image) to get jwt-php package for JWT authentication after
COPY --from=composer:2.9.5 /usr/bin/composer /usr/bin/composer

# Enable apache mod_rewrite module (to redirect to index.php)
RUN a2enmod rewrite

# Define the document root to /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
# Update the apache configuration to use the new document root (using sed to replace the default document root with the new one)
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf && \
    sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf && \
    sed -i '/<Directory ${APACHE_DOCUMENT_ROOT}>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Activate the php logging to the apache error log (to be able to see php errors in the apache logs)
ENV PHP_INI_DIR=/usr/local/etc/php
RUN cp "${PHP_INI_DIR}/php.ini-production" "${PHP_INI_DIR}/php.ini" && \
    echo "log_errors = On" >> "${PHP_INI_DIR}/php.ini" && \
    echo "error_log = /var/log/apache2/error.log" >> "${PHP_INI_DIR}/php.ini"

# Change the upload_max_filesize, post_max_size and max_file_uploads to allow larger file uploads (for game images)
RUN sed -ri -e 's!upload_max_filesize = 2M!upload_max_filesize = 10M!g' "${PHP_INI_DIR}/php.ini" && \
    sed -ri -e 's!post_max_size = 8M!post_max_size = 50M!g' "${PHP_INI_DIR}/php.ini" && \
    sed -ri -e 's!max_file_uploads = 20!max_file_uploads = 20!g' "${PHP_INI_DIR}/php.ini"

# Copy our src/ and public/ folders to the container
COPY src/ /var/www/html/src/
COPY public/ /var/www/html/public/
# Copy the composer.json file to the container to install dependencies
COPY composer.json /var/www/html/composer.json

# Install composer
# and crete the directory that will contain the uploaded images and set permissions for the apache user 'www-data' to access
WORKDIR /var/www/html
RUN composer install --no-dev --no-interaction --optimize-autoloader &&  \
    mkdir -p "/var/www/html/public/img/games" && chown -R www-data:www-data /var/www/html/public/img/games

EXPOSE 80

