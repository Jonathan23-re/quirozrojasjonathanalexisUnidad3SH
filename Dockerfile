FROM php:8.2-apache

# Instalar la extensión para conectar PHP con MySQL
RUN docker-php-ext-install mysqli

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Directorio de la aplicación
WORKDIR /var/www/html

# Copiar el proyecto al servidor
COPY . /var/www/html/

# Permisos de los archivos
RUN chown -R www-data:www-data /var/www/html

# Puerto del servidor web
EXPOSE 80
