FROM dunglas/frankenphp:1-php8.4

# Instala utilitários e extensões PHP (MySQL, PostgreSQL, Redis, Zip, GD, Intl, BCMath)
RUN install-php-extensions \
    pdo_mysql \
    pdo_pgsql \
    redis \
    zip \
    gd \
    intl \
    bcmath \
    opcache \
    pcntl

# Instala o Composer oficialmente
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copia configurações personalizadas do PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

# Define diretório de trabalho
WORKDIR /app

# Variável para o FrankenPHP servir a pasta public do Laravel
ENV SERVER_NAME=:80
ENV FRANKENPHP_CONFIG="worker ./public/index.php"
