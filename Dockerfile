FROM composer:latest as composer

FROM php:8.0-fpm as base

WORKDIR /var/www

COPY --from=composer /usr/bin/composer /usr/bin/composer

ENTRYPOINT ["./entrypoint.sh"]

CMD ["start"]

FROM base as development

RUN apt update  && \
    pecl install xdebug && \
	touch /var/log/xdebug.log

CMD ["start"]
