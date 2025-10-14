#!/bin/bash

set -e

echo "========================================"
echo "Task API Installation Script"
echo "========================================"
echo ""

# Check PHP
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed"
    exit 1
fi

PHP_VERSION=$(php -v | head -n1 | cut -d' ' -f2 | cut -d'.' -f1,2)
echo "[OK] PHP $PHP_VERSION found"

# Check Composer
if ! command -v composer &> /dev/null; then
    echo "[ERROR] Composer is not installed"
    exit 1
fi
echo "[OK] Composer found"

# Check Docker
if ! command -v docker &> /dev/null; then
    echo "[ERROR] Docker is not installed"
    exit 1
fi
echo "[OK] Docker found"

# Check if Docker is running
if ! docker info >/dev/null 2>&1; then
    echo "Docker is not running. Starting Docker..."
    open -a Docker
    echo "Waiting for Docker to start..."

    # Wait up to 30 seconds for Docker to start
    for i in {1..30}; do
        if docker info >/dev/null 2>&1; then
            echo "[OK] Docker started successfully!"
            break
        fi
        sleep 1
    done

    if ! docker info >/dev/null 2>&1; then
        echo "[ERROR] Docker failed to start. Please start Docker Desktop manually."
        exit 1
    fi
fi
echo ""

# Install dependencies
echo "Installing PHP dependencies..."
composer install --no-interaction --quiet --no-scripts
composer dump-autoload --quiet
echo "[OK] Dependencies installed"
echo ""

# Setup environment
echo "Setting up environment..."
if [ ! -f ".env" ]; then
    echo "[ERROR] .env file not found"
    exit 1
fi
echo "[OK] .env file found"

# Generate JWT keys
mkdir -p config/jwt

if [ ! -f "config/jwt/private.pem" ] || [ ! -f "config/jwt/public.pem" ]; then
    echo "Generating JWT keys..."
    rm -f config/jwt/private.pem config/jwt/public.pem
    openssl genpkey -out config/jwt/private.pem -aes256 -algorithm rsa -pkeyopt rsa_keygen_bits:4096 -pass pass:your_jwt_passphrase_here 2>/dev/null
    openssl pkey -in config/jwt/private.pem -pubout -out config/jwt/public.pem -passin pass:your_jwt_passphrase_here 2>/dev/null
    chmod 600 config/jwt/private.pem
    chmod 644 config/jwt/public.pem
    echo "[OK] JWT keys generated"
else
    echo "[OK] JWT keys already exist"
fi
echo ""

# Stop existing containers
echo "Stopping existing containers..."
docker compose down >/dev/null 2>&1

# Start Docker
echo "Starting PostgreSQL..."
docker compose up -d
echo "[OK] PostgreSQL started"

# Wait for database
echo "Waiting for database to be ready..."
sleep 10

# Clear cache
php bin/console cache:clear >/dev/null 2>&1

# Create database
echo "Creating database..."
php bin/console doctrine:database:create --if-not-exists >/dev/null 2>&1
echo "[OK] Database created"

# Run migrations
echo "Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction >/dev/null 2>&1
echo "[OK] Migrations completed"
echo ""

echo "========================================"
echo "Installation completed successfully!"
echo "========================================"
echo ""
echo "Available commands:"
echo "  ./start.sh - Start the API server"
echo "  ./stop.sh  - Stop everything"
echo ""
echo "To start the server:"
echo "  ./start.sh"
echo ""
echo "API will be available at: http://127.0.0.1:8000"
echo ""
