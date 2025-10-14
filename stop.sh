#!/bin/bash
echo "Stopping Task API..."

pkill -f "php -S 127.0.0.1:8000" 2>/dev/null
docker compose down

echo "Stopped!"
