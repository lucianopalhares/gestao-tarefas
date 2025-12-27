FROM php:8.4-fpm

# Definição do diretório de trabalho
WORKDIR /var/www

# Instalação de dependências do sistema
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    libzip-dev \
    libpq-dev \
    libonig-dev \
    postgresql-client

# Limpeza do cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Instalação de extensões PHP (importante para Laravel + Postgres)
RUN docker-php-ext-install pdo_pgsql mbstring zip exif pcntl
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install gd

# Instalação do Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Adição de usuário para a aplicação Laravel
RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www

# Copia as permissões do diretório
COPY --chown=www:www . /var/www

# Troca para o usuário www
USER www

# Exposição da porta
EXPOSE 9000

CMD ["php-fpm"]
