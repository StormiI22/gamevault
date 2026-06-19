FROM php:8.2-apache

# Installe les extensions PHP nécessaires pour se connecter à MySQL
RUN docker-php-ext-install pdo pdo_mysql
