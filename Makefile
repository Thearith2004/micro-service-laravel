.PHONY: help build up down restart logs ps shell test clean install

# Default target
help:
	@echo "Laravel Microservice - Available Commands:"
	@echo ""
	@echo "  make build          - Build all Docker images"
	@echo "  make up             - Start all services"
	@echo "  make down           - Stop all services"
	@echo "  make restart        - Restart all services"
	@echo "  make logs           - View logs from all services"
	@echo "  make ps              - Show running containers"
	@echo "  make shell-gateway   - Open shell in API Gateway"
	@echo "  make shell-iam       - Open shell in IAM Service"
	@echo "  make shell-product   - Open shell in Product Service"
	@echo "  make test           - Run all tests"
	@echo "  make install        - Install dependencies for all services"
	@echo "  make clean          - Clean up containers, volumes, and images"
	@echo "  make migrate        - Run database migrations"
	@echo "  make seed           - Seed databases"
	@echo "  make backup         - Backup databases"
	@echo ""

# Build Docker images
build:
	docker-compose build

# Start all services
up:
	docker-compose up -d

# Stop all services
down:
	docker-compose down

# Restart all services
restart:
	docker-compose restart

# View logs
logs:
	docker-compose logs -f

# Show running containers
ps:
	docker-compose ps

# Shell access
shell-gateway:
	docker-compose exec api-gateway bash

shell-iam:
	docker-compose exec iam-service bash

shell-product:
	docker-compose exec product-service bash

# Run tests
test:
	@echo "Running API Gateway tests..."
	docker-compose exec api-gateway php artisan test || true
	@echo "Running IAM Service tests..."
	docker-compose exec iam-service php artisan test || true
	@echo "Running Product Service tests..."
	docker-compose exec product-service php artisan test || true

# Install dependencies
install:
	@echo "Installing API Gateway dependencies..."
	docker-compose exec api-gateway composer install
	@echo "Installing IAM Service dependencies..."
	docker-compose exec iam-service composer install
	@echo "Installing Product Service dependencies..."
	docker-compose exec product-service composer install

# Clean up
clean:
	docker-compose down -v --rmi all

# Database operations
migrate:
	@echo "Running migrations for IAM Service..."
	docker-compose exec iam-service php artisan migrate
	@echo "Running migrations for Product Service..."
	docker-compose exec product-service php artisan migrate

seed:
	@echo "Seeding IAM Service database..."
	docker-compose exec iam-service php artisan db:seed
	@echo "Seeding Product Service database..."
	docker-compose exec product-service php artisan db:seed

# Backup databases
backup:
	@echo "Backing up databases..."
	@mkdir -p backups
	docker-compose exec iam-db mysqldump -u root -psecret iam > backups/iam_$(shell date +%Y%m%d_%H%M%S).sql
	docker-compose exec product-db mysqldump -u root -psecret product > backups/product_$(shell date +%Y%m%d_%H%M%S).sql
	@echo "Backups created in ./backups/"


