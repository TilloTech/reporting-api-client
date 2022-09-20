FROM composer:latest as composer

FROM php:8.0-fpm as base

WORKDIR /var/www

RUN apt update && apt install -y \
	build-essential \
	git \
	g++

RUN apt install -y libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    libzip-dev \
    zlib1g-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    zip \
    links \
    jpegoptim optipng pngquant gifsicle \
    unzip \
    curl \
	procps

RUN docker-php-ext-configure intl && \
	docker-php-ext-configure gd --with-jpeg=/usr/include/ --with-freetype=/usr/include/

RUN docker-php-ext-install pdo_mysql mbstring zip exif pcntl gd intl opcache xml zip bcmath soap

RUN apt purge openssh-client -y && \
	apt autoremove -y

COPY --from=composer /usr/bin/composer /usr/bin/composer

ENTRYPOINT ["./entrypoint.sh"]

FROM base as vendor

RUN apt install -y git

WORKDIR /build

COPY composer.json composer.lock /build/

RUN composer install --no-dev --no-scripts --no-autoloader

FROM base as production

ARG GID=101
ARG UID=101

RUN set -x \
	&& addgroup --gid $GID tillo \
	&& adduser --system --uid $UID --gid $GID --disabled-login tillo

COPY --from=vendor --chown=tillo:tillo /build/vendor/ vendor/

COPY --chown=tillo:tillo . .

USER tillo

RUN composer dump-autoload --no-scripts

CMD ["start"]

FROM base as development

RUN apt update && \
    pecl install xdebug && \
    && echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_host = host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini && \
    touch /var/log/xdebug.log

CMD ["start"]

FROM base as testing

RUN echo "memory_limit=2G" > /usr/local/etc/php/conf.d/mem_limit.ini

COPY . .

RUN composer install

CMD ["start"]
