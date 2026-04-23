FROM php:8.3-fpm-alpine

# System deps
RUN apk add --no-cache \
        git \
        unzip \
        icu-dev \
        libzip-dev \
        oniguruma-dev \
        libxml2-dev \
        autoconf \
        g++ \
        make \
        bash \
        linux-headers

# PHP extensions required by Symfony + Doctrine + MySQL
RUN docker-php-ext-configure intl \
 && docker-php-ext-install -j$(nproc) \
        intl \
        pdo_mysql \
        mysqli \
        opcache \
        zip \
        bcmath

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Symfony CLI (handy)
RUN wget -O - https://get.symfony.com/cli/installer | bash \
 && mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

WORKDIR /var/www/html

CMD ["php-fpm"]
