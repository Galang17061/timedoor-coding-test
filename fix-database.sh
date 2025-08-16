#!/bin/bash

# Run all migrations including Laravel's built-in session migrations
php artisan migrate:fresh --force

# Run the seeders
php artisan db:seed

echo "Database migration and seeding completed!"
