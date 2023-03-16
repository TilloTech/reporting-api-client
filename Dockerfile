FROM composer:latest as composer

FROM php:8.0 as base

WORKDIR /var/www

RUN apt update && apt install -y \
	build-essential \
	git \
    zip

COPY --from=composer /usr/bin/composer /usr/bin/composer

ENTRYPOINT ["./entrypoint.sh"]

CMD ["start"]

FROM base as development

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions xdebug pcov && \
	touch /var/www/logs/xdebug.log

CMD ["start"]
