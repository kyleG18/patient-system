#!/bin/bash
echo "Running Migrations and Seeding..."
php artisan migrate --force
php artisan db:seed --force
echo "Starting Laravel Server..."
php artisan serve --host=0.0.0.0 --port=$PORT
