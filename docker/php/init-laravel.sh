#!/bin/sh

# Script de inicialización de Laravel
# Este script se ejecuta cuando el contenedor PHP se inicia por primera vez

if [ ! -f /var/www/html/composer.json ]; then
    echo "Instalando Laravel 11..."
    composer create-project laravel/laravel:^11.0 /var/www/html --prefer-dist --no-interaction
    echo "Laravel instalado correctamente"
else
    echo "Laravel ya está instalado"
fi

# Instalar dependencias si existen
if [ -f /var/www/html/composer.json ]; then
    echo "Instalando dependencias de Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Configurar permisos
chown -R www:www /var/www/html
chmod -R 755 /var/www/html
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

echo "Inicialización completada"

