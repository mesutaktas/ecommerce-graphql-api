#!/bin/bash
set -e

# Deployment script for E-Commerce GraphQL API
echo "Starting deployment..."

# Check if Docker and Docker Compose are installed
if ! command -v docker &> /dev/null; then
    echo "Docker is not installed. Please install Docker first."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Environment setup
ENVIRONMENT=${1:-development}
echo "Deploying for environment: $ENVIRONMENT"

# Generate secrets if they don't exist
if [ ! -f "secrets/postgres_password.txt" ]; then
    echo "Generating secrets..."
    ./docker/generate-secrets.sh
fi

# Build and start services
echo "Building Docker images..."
docker-compose build --no-cache

echo "Starting services..."
if [ "$ENVIRONMENT" = "production" ]; then
    docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
else
    docker-compose up -d
fi

# Wait for services to be healthy
echo "Waiting for services to be healthy..."
sleep 30

# Check service health
echo "Checking service health..."
docker-compose ps

# Run database migrations
echo "Running database migrations..."
docker-compose exec php-fpm php artisan migrate --force

# Clear and cache configuration
echo "Optimizing application..."
docker-compose exec php-fpm php artisan config:cache
docker-compose exec php-fpm php artisan route:cache
docker-compose exec php-fpm php artisan view:cache

# Start monitoring (optional)
if [ "$ENVIRONMENT" = "production" ]; then
    echo "Starting monitoring services..."
    docker-compose -f docker/monitoring/docker-compose.monitoring.yml up -d
fi

echo "Deployment completed successfully!"
echo ""
echo "Services are running on:"
echo "- Application: http://localhost"
echo "- GraphQL Playground: http://localhost/graphql"
if [ "$ENVIRONMENT" = "production" ]; then
    echo "- Monitoring (Grafana): http://localhost:3000"
    echo "- Metrics (Prometheus): http://localhost:9090"
fi
echo ""
echo "To view logs: docker-compose logs -f"
echo "To stop services: docker-compose down"