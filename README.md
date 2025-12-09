# Laravel Microservice Architecture

A production-ready microservices architecture built with Laravel, featuring API Gateway, IAM Service, and Product Service.

## 📁 Project Structure

```
laravel-microservice/
├── api-gateway/          # API Gateway service (Laravel)
├── services/             # Microservices
│   ├── iam-service/      # Identity & Access Management
│   └── product-service/  # Product Management
├── shared/               # Shared libraries and utilities
├── infra/                # Infrastructure configurations
│   ├── docker/          # Docker configurations
│   ├── mysql/           # MySQL configurations
│   ├── nginx/           # Nginx configurations
│   ├── rabbitmq/        # RabbitMQ configurations
│   ├── redis/           # Redis configurations
│   ├── monitoring/      # Monitoring stack (Prometheus, Grafana)
│   ├── logging/         # Logging stack (Loki, Fluent Bit)
│   ├── k8s/             # Kubernetes manifests
│   └── env/             # Environment configurations
├── scripts/              # Deployment and utility scripts
├── docs/                 # Documentation
├── tests/                # Integration and E2E tests
├── storage/              # Shared storage (JWT keys, etc.)
└── docker-compose.yml    # Docker Compose configuration
```

## 🚀 Quick Start

### Prerequisites

- Docker & Docker Compose
- PHP 8.2+ (for local development)
- Composer

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-microservice
   ```

2. **Start all services**
   ```bash
   make up
   # or
   ./scripts/start.sh
   ```

3. **Run migrations**
   ```bash
   make migrate
   ```

4. **Access services**
   - API Gateway: http://localhost:8000
   - IAM Service: http://localhost:8001
   - Product Service: http://localhost:8002

## 📚 Services

### API Gateway
- **Port**: 8000
- **Framework**: Laravel 12
- **Purpose**: Single entry point, routing, authentication

### IAM Service
- **Port**: 8001
- **Framework**: Lumen
- **Purpose**: User authentication, authorization, JWT token management

### Product Service
- **Port**: 8002
- **Framework**: Laravel 12
- **Purpose**: Product and category management

## 🛠️ Available Commands

### Using Makefile

```bash
make help          # Show all available commands
make build         # Build all Docker images
make up            # Start all services
make down          # Stop all services
make restart       # Restart all services
make logs          # View logs
make test          # Run all tests
make migrate       # Run database migrations
make backup        # Backup databases
```

### Using Scripts

```bash
./scripts/start.sh      # Start all services
./scripts/deploy.sh     # Deploy to environment
./scripts/backup.sh     # Backup databases
```

## 🔐 Authentication

The API Gateway uses JWT authentication for protected routes. Public routes (GET requests to `/api/v1/categories`, `/api/v1/products`) don't require authentication.

### Getting a JWT Token

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password"}'
```

### Using JWT Token

```bash
curl -X GET http://localhost:8000/api/v1/products \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## 📡 API Endpoints

### Public Endpoints

- `GET /api/v1/categories` - List all categories
- `GET /api/v1/categories/{id}` - Get category by ID or slug
- `GET /api/v1/products` - List all products
- `GET /api/v1/products/featured` - Get featured products
- `GET /api/v1/products/{id}` - Get product by ID or slug

### Protected Endpoints

All POST, PUT, DELETE operations require JWT authentication.

## 🧪 Testing

```bash
# Run all tests
make test

# Run specific service tests
docker-compose exec api-gateway php artisan test
docker-compose exec iam-service php artisan test
docker-compose exec product-service php artisan test
```

## 📊 Monitoring & Logging

- **Prometheus**: Metrics collection
- **Grafana**: Visualization dashboards
- **Loki**: Log aggregation
- **Fluent Bit**: Log forwarding

## 🔄 Deployment

### Local Development

```bash
make up
```

### Staging/Production

```bash
./scripts/deploy.sh staging
# or
./scripts/deploy.sh production
```

## 💾 Backup & Restore

```bash
# Create backup
make backup
# or
./scripts/backup.sh

# Backups are stored in ./backups/
```

## 🏗️ Architecture

```
┌─────────────┐
│   Client    │
└──────┬──────┘
       │
       ▼
┌─────────────┐
│ API Gateway │ ◄─── JWT Authentication
└──────┬──────┘
       │
       ├──────────┬──────────┐
       ▼          ▼          ▼
┌──────────┐  ┌──────────┐  ┌──────────┐
│   IAM    │  │ Product  │  │  Other   │
│ Service  │  │ Service  │  │ Services │
└────┬─────┘  └────┬─────┘  └────┬─────┘
     │             │              │
     ▼             ▼              ▼
┌──────────┐  ┌──────────┐  ┌──────────┐
│  MySQL   │  │  MySQL   │  │  MySQL   │
└──────────┘  └──────────┘  └──────────┘
```

## 📝 Environment Variables

Copy `.env.example` to `.env` and configure:

- Database connections
- JWT keys
- Service URLs
- Redis configuration

## 🤝 Contributing

1. Create a feature branch
2. Make your changes
3. Run tests: `make test`
4. Submit a pull request

## 📄 License

[Your License Here]

## 🆘 Support

For issues and questions, please open an issue on GitHub.


