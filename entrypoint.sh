#!/bin/sh

if [ "$1" = "start" ]; then
	echo "Running"
	exec php-fpm
else
	echo "$@"
	exec "$@"
fi


