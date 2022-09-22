#!/bin/sh

if [ "$1" = "start" ]; then
	echo "Running"
	exec php
else
	echo "$@"
	exec "$@"
fi


