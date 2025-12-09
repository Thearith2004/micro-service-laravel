#!/bin/bash

# Start Laravel Microservice
# This script starts all services in the correct order

set -e

echo "🚀 Starting Laravel Microservice..."

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker first."
    exit 1
fi

# Start infrastructure services first
echo "📦 Starting infrastructure services (Redis, MySQL)..."
docker-compose up -d redis iam-db product-db

# Wait for databases to be ready
echo "⏳ Waiting for databases to be ready..."
sleep 10

# Start microservices
echo "🔧 Starting microservices..."
docker-compose up -d iam-service product-service

# Wait a bit for services to initialize
sleep 5

# Start API Gateway
echo "🌐 Starting API Gateway..."
docker-compose up -d api-gateway

# Wait for all services to be ready
echo "⏳ Waiting for all services to be ready..."
sleep 5

# Check service status
echo ""
echo "✅ Service Status:"
docker-compose ps

echo ""
echo "🎉 All services started successfully!"
echo ""
echo "📋 Service URLs:"
echo "   API Gateway:    http://localhost:8000"
echo "   IAM Service:    http://localhost:8001"
echo "   Product Service: http://localhost:8002"
echo ""
echo "📝 View logs: docker-compose logs -f"
echo "🛑 Stop services: docker-compose down"


