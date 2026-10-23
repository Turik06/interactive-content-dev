FROM php:8.3-fpm

ARG USER_ID=1000
ARG GROUP_ID=1000

RUN if getent group $GROUP_ID; then \
        USER_GROUP=$(getent group $GROUP_ID | cut -d: -f1); \
    else \
        groupadd -g $GROUP_ID laravel_user && USER_GROUP=laravel_user; \
    fi && \
    useradd -u $USER_ID -g $USER_GROUP -m -s /bin/bash laravel_user || true

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql zip gd bcmath soap \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

USER $USER_ID
