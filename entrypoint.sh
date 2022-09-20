#!/bin/sh

clean_up(){
	echo cleaning up
	while pgrep php > /dev/null
	do
		sleep 1
	done
	exit 0
}

if [ "$1" = "start" ]; then
	echo "Running"
	exec php-fpm
else
	echo "$@"
	exec "$@"
fi


