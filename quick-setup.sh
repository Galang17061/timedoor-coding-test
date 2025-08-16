#!/bin/bash

# Create Laravel project directly
echo "Setting up new Laravel project..."
composer create-project laravel/laravel laravel-temp
mv laravel-temp/* .
mv laravel-temp/.* . 2>/dev/null || true
rmdir laravel-temp

# Configure database connection
sed -i 's/DB_HOST=127.0.0.1/DB_HOST=db/g' .env
sed -i 's/DB_DATABASE=laravel/DB_DATABASE=bookstore/g' .env
sed -i 's/DB_USERNAME=root/DB_USERNAME=bookstore/g' .env
sed -i 's/DB_PASSWORD=/DB_PASSWORD=secret/g' .env

# Set permissions
chmod -R 775 storage bootstrap/cache

# Install dependencies
composer require laravel/ui
composer require fakerphp/faker

# Run migrations and seeders
php artisan migrate --force
php artisan db:seed

echo "Laravel installation completed!"
