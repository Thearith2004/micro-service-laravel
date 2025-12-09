# Architecture Documentation

## System Architecture

### Overview

The Laravel Microservice architecture follows a distributed microservices pattern with an API Gateway as the single entry point.

### Components

1. **API Gateway** - Routes requests, handles authentication
2. **IAM Service** - Identity and Access Management
3. **Product Service** - Product and category management
4. **Shared Libraries** - Common utilities and DTOs

### Communication Flow

```
Client → API Gateway → Microservice → Database
```

### Authentication Flow

```
Client → API Gateway (JWT Check) → Microservice → Response
```

## Design Patterns

- **API Gateway Pattern** - Single entry point
- **Service Discovery** - Docker Compose networking
- **Shared Libraries** - Code reuse across services
- **JWT Authentication** - Stateless authentication

## Technology Stack

- **Laravel 12** - API Gateway, Product Service
- **Lumen** - IAM Service
- **MySQL 8.0** - Database
- **Redis 7** - Caching
- **Docker** - Containerization
- **Docker Compose** - Orchestration


