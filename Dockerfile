FROM php:7.4-fpm

# Instala las extensiones necesarias para la imagen
RUN docker-php-ext-install pdo pdo_mysql mysqli

WORKDIR /var/www/html

COPY src/ .

RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000

CMD ["php-fpm"]
