#!/bin/bash
set -e

cd ~/simrs
git pull
composer install --no-dev --optimize-autoloader --no-interaction
rsync -av --exclude='index.php' --exclude='storage' ~/simrs/public/ ~/public_html/
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
