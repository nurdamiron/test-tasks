#!/bin/bash
echo "Starting Task API..."

# Check if Docker is running
if ! docker info >/dev/null 2>&1; then
    echo "Docker is not running. Starting Docker..."
    open -a Docker
    echo "Waiting for Docker to start..."

    # Wait up to 30 seconds for Docker to start
    for i in {1..30}; do
        if docker info >/dev/null 2>&1; then
            echo "Docker started successfully!"
            break
        fi
        sleep 1
    done

    if ! docker info >/dev/null 2>&1; then
        echo "ERROR: Docker failed to start. Please start Docker Desktop manually."
        exit 1
    fi
fi

# Check if database is running
if ! docker ps | grep -q "postgres"; then
    echo "Starting database..."
    docker compose up -d
    echo "Waiting for database to be ready..."
    sleep 5
fi

# Clear Symfony cache
php bin/console cache:clear >/dev/null 2>&1

echo ""
echo "========================================"
echo "Server starting at http://127.0.0.1:8000"
echo "========================================"
echo "Press Ctrl+C to stop"
echo ""

php -S 127.0.0.1:8000 -t public/
