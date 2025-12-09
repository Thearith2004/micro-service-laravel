# Infrastructure Configuration

This directory contains all infrastructure-related configurations for the Laravel Microservice architecture.

## 📁 Directory Structure

```
infra/
├── docker/          # Docker configurations and Dockerfiles
├── mysql/          # MySQL database configurations
├── nginx/          # Nginx web server configurations
├── rabbitmq/       # RabbitMQ message queue configurations
├── redis/          # Redis cache configurations
├── monitoring/     # Monitoring stack configurations
│   ├── prometheus/ # Prometheus metrics collection
│   └── grafana/    # Grafana dashboards
├── logging/        # Logging stack configurations
│   ├── loki/       # Loki log aggregation
│   └── fluent-bit/ # Fluent Bit log forwarding
├── k8s/            # Kubernetes manifests
│   ├── deployments/
│   ├── services/
│   ├── ingress/
│   ├── secrets/
│   ├── configmap/
│   └── autoscale/
└── env/            # Environment-specific configurations
    ├── local/
    ├── staging/
    └── production/
```

## 🐳 Docker

Docker configurations for building and running services.

## 🗄️ MySQL

Database initialization scripts and configuration files.

- `iam-db-init.sql` - IAM service database schema
- `product-db-init.sql` - Product service database schema
- `gateway-db-init.sql` - API Gateway database schema (if needed)

## 🌐 Nginx

Nginx reverse proxy configurations for production deployments.

## 📊 Monitoring

### Prometheus
- Metrics collection configuration
- Service discovery rules
- Alerting rules

### Grafana
- Dashboard definitions
- Data source configurations

## 📝 Logging

### Loki
- Log aggregation configuration
- Retention policies

### Fluent Bit
- Log forwarding rules
- Parsing configurations

## ☸️ Kubernetes

Kubernetes manifests for container orchestration:

- **deployments/** - Deployment configurations
- **services/** - Service definitions
- **ingress/** - Ingress rules
- **secrets/** - Secret management
- **configmap/** - Configuration maps
- **autoscale/** - Horizontal Pod Autoscaler configs

## 🔧 Environment Configurations

Environment-specific settings:

- **local/** - Local development
- **staging/** - Staging environment
- **production/** - Production environment

Each environment directory should contain:
- `.env` files
- Configuration overrides
- Environment-specific scripts


