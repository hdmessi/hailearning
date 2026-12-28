#!/bin/sh
set -eu
mkdir -p application/cache application/logs uploads
chown -R www-data:www-data application/cache application/logs uploads
exec php-fpm
