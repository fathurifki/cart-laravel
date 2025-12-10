#!/bin/bash

echo "🚀 Setting up Laravel project with Docker..."

# Check if .env exists
if [ ! -f .env ]; then
    echo "📝 Creating .env file from env.example..."
    cp env.example .env
fi

# Build and start containers
echo "🐳 Building Docker containers..."
docker-compose build

echo "📦 Starting Docker containers..."
docker-compose up -d

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Install Laravel dependencies (using Composer inside Docker)
echo "📥 Installing Laravel dependencies..."
docker-compose exec -T app composer install

# Generate application key
echo "🔑 Generating application key..."
docker-compose exec -T app php artisan key:generate

# Run migrations
echo "🗄️  Running database migrations..."
docker-compose exec -T app php artisan migrate

echo "✅ Setup complete!"
echo ""
echo "🌐 Application: http://localhost:8000"
echo "🗄️  phpMyAdmin: http://localhost:8080"
echo ""
echo "Useful commands:"
echo "  docker-compose up -d          # Start containers"
echo "  docker-compose down           # Stop containers"
echo "  docker-compose exec app bash  # Access app container"
echo "  docker-compose logs -f app    # View app logs"

