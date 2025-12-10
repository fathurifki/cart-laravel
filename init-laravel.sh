#!/bin/bash

echo "🚀 Initializing Laravel project with Docker..."

# Check if Laravel is already installed
if [ -f "artisan" ]; then
    echo "⚠️  Laravel appears to be already installed. Skipping..."
    exit 0
fi

# Create a temporary container to install Laravel
echo "📦 Creating Laravel project..."
docker run --rm -v $(pwd):/app composer create-project laravel/laravel temp-laravel

# Move Laravel files to current directory
echo "📁 Moving Laravel files..."
mv temp-laravel/* temp-laravel/.* . 2>/dev/null || true
rmdir temp-laravel

# Set proper permissions
echo "🔐 Setting permissions..."
if [ "$(uname)" == "Darwin" ]; then
    # macOS
    chmod -R 775 storage bootstrap/cache
else
    # Linux - will be handled by Docker
    echo "Permissions will be set by Docker container"
fi

echo "✅ Laravel project initialized!"
echo ""
echo "Next steps:"
echo "  1. Run ./setup.sh to configure Docker and install dependencies"
echo "  2. Or manually: docker-compose up -d"

