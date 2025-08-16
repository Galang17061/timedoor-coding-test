#!/bin/bash

# Check if Laravel is already installed
if [ ! -f "artisan" ]; then
    echo "Creating a fresh Laravel installation..."
    
    # Move current files to a temporary location except .env and vendor
    mkdir -p /tmp/bookstore-backup
    find . -maxdepth 1 -not -path "./vendor*" -not -path "./.env*" -not -path "." -not -path ".." -exec mv {} /tmp/bookstore-backup/ \;
    
    # Create Laravel project
    composer create-project --prefer-dist laravel/laravel .
    
    # Restore our important files from backup if they exist
    mkdir -p app/Models app/Http/Controllers database/migrations database/seeders database/factories resources/views/books resources/views/authors resources/views/ratings resources/views/layouts
    
    # Restore model files
    if [ -d "/tmp/bookstore-backup/app/Models" ]; then
        cp -rf /tmp/bookstore-backup/app/Models/* ./app/Models/ 2>/dev/null || true
    fi
    
    # Restore controllers
    if [ -d "/tmp/bookstore-backup/app/Http/Controllers" ]; then
        cp -rf /tmp/bookstore-backup/app/Http/Controllers/* ./app/Http/Controllers/ 2>/dev/null || true
    fi
    
    # Restore migrations
    if [ -d "/tmp/bookstore-backup/database/migrations" ]; then
        cp -rf /tmp/bookstore-backup/database/migrations/* ./database/migrations/ 2>/dev/null || true
    fi
    
    # Restore seeders
    if [ -d "/tmp/bookstore-backup/database/seeders" ]; then
        cp -rf /tmp/bookstore-backup/database/seeders/* ./database/seeders/ 2>/dev/null || true
    fi
    
    # Restore factories
    if [ -d "/tmp/bookstore-backup/database/factories" ]; then
        cp -rf /tmp/bookstore-backup/database/factories/* ./database/factories/ 2>/dev/null || true
    fi
    
    # Restore views
    if [ -d "/tmp/bookstore-backup/resources/views" ]; then
        cp -rf /tmp/bookstore-backup/resources/views/* ./resources/views/ 2>/dev/null || true
    fi
    
    # Restore routes
    if [ -d "/tmp/bookstore-backup/routes" ]; then
        cp -rf /tmp/bookstore-backup/routes/* ./routes/ 2>/dev/null || true
    fi
    
    # Restore .env and other files in root directory
    cp -f /tmp/bookstore-backup/.env* ./ 2>/dev/null || true
    cp -f /tmp/bookstore-backup/README.md ./ 2>/dev/null || true
    
    # Clean up
    rm -rf /tmp/bookstore-backup
fi

# Set proper permissions
chmod -R 775 storage bootstrap/cache

# Install required packages
composer require laravel/ui
composer require fakerphp/faker

# Generate application key if needed
if [ -z "$(grep "^APP_KEY=" .env | grep -v "APP_KEY=$")" ]; then
    php artisan key:generate
fi

# Configure database connection in .env file if it doesn't exist
if ! grep -q "DB_HOST=db" .env; then
    sed -i 's/DB_HOST=127.0.0.1/DB_HOST=db/g' .env
    sed -i 's/DB_DATABASE=laravel/DB_DATABASE=bookstore/g' .env
    sed -i 's/DB_USERNAME=root/DB_USERNAME=bookstore/g' .env
    sed -i 's/DB_PASSWORD=/DB_PASSWORD=secret/g' .env
fi

# Run database migrations with force flag to avoid confirmation prompts
php artisan migrate --force

# Generate fake data
php artisan db:seed

echo "Laravel installation completed!"
