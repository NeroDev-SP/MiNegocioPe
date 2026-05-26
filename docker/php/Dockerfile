FROM php:8.3-fpm-alpine

# Dependencias del sistema
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    postgresql-dev \
    oniguruma-dev \
    icu-dev \
    freetype-dev \
    libjpeg-turbo-dev \
    libxml2-dev

# Extensiones PHP
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_pgsql \
    pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    opcache \
    xml

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Usuario
RUN addgroup -g 1000 www \
    && adduser -u 1000 -G www -s /bin/sh -D www

# Directorio de trabajo
WORKDIR /var/www/html

# 🔑 CRÍTICO PARA LARAVEL
RUN mkdir -p storage bootstrap/cache \
    && chown -R www:www /var/www/html

# Cambiar usuario AL FINAL
USER www

EXPOSE 9000

CMD ["php-fpm"]
