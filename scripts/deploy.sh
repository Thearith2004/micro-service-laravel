#!/bin/bash

# Deployment script for Laravel Microservice
# Usage: ./scripts/deploy.sh [environment]
# Example: ./scripts/deploy.sh production

set -e

ENVIRONMENT=${1:-staging}

echo "🚀 Deploying Laravel Microservice to ${ENVIRONMENT}..."

# Validate environment
if [[ ! "$ENVIRONMENT" =~ ^(local|staging|production)$ ]]; then
    echo "❌ Invalid environment: $ENVIRONMENT"
    echo "   Valid options: local, staging, production"
    exit 1
fi

# Load environment-specific configuration
if [ -f "infra/env/${ENVIRONMENT}/.env" ]; then
    echo "📋 Loading ${ENVIRONMENT} environment configuration..."
    export $(cat infra/env/${ENVIRONMENT}/.env | grep -v '^#' | xargs)
else
    echo "⚠️  No environment file found for ${ENVIRONMENT}, using defaults"
fi

# Build images
echo "🔨 Building Docker images..."
docker-compose build

# Run database migrations
echo "📊 Running database migrations..."
docker-compose exec -T iam-service php artisan migrate --force
docker-compose exec -T product-service php artisan migrate --force

# Clear caches
echo "🧹 Clearing caches..."
docker-compose exec -T api-gateway php artisan config:clear
docker-compose exec -T api-gateway php artisan cache:clear
docker-compose exec -T iam-service php artisan config:clear
docker-compose exec -T product-service php artisan config:clear

# Restart services
echo "🔄 Restarting services..."
docker-compose restart

# Health check
echo "🏥 Performing health checks..."
sleep 5

if curl -f http://localhost:8000/up > /dev/null 2>&1; then
    echo "✅ API Gateway is healthy"
else
    echo "❌ API Gateway health check failed"
    exit 1
fi

echo ""
echo "✅ Deployment to ${ENVIRONMENT} completed successfully!"


