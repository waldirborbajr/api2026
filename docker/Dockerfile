FROM php:7.4-apache

# Instala dependências
RUN apt-get update && apt-get install -y \
    firebird-dev \
    libicu-dev \
    && rm -rf /var/lib/apt/lists/*

# Baixa o instalador de extensões
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/

# Permissão e instala pdo_firebird
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions pdo_firebird

# Habilita mod_rewrite (caso seu projeto PHP use URLs amigáveis)
RUN a2enmod rewrite

# Define a pasta do projeto
COPY . /var/www/html

# Permissão (ajuste conforme necessário)
RUN chown -R www-data:www-data /var/www/html
