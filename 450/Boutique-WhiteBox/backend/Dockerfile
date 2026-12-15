FROM php:8.3-apache
RUN apt-get update && apt-get install -y \
    zlib1g-dev \
    libzip-dev \
    pkg-config \
    libzstd-dev \
    unzip
RUN docker-php-ext-install zip exif mysqli pdo pdo_mysql sockets
RUN a2enmod rewrite
RUN a2enmod headers
COPY ./conf/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer self-update
RUN composer install
EXPOSE 80