# Development Guide

## Setup

1. Clone the repository
2. Copy environment files
3. Start services: `make up`
4. Run migrations: `make migrate`

## Development Workflow

1. Create a feature branch
2. Make changes
3. Run tests: `make test`
4. Commit and push

## Running Services Locally

```bash
# Start all services
make up

# View logs
make logs

# Access service shell
make shell-gateway
make shell-iam
make shell-product
```

## Testing

```bash
# Run all tests
make test

# Run specific service tests
docker-compose exec api-gateway php artisan test
```

## Code Style

Follow PSR-12 coding standards.

## Debugging

- Enable debug mode in `.env`: `APP_DEBUG=true`
- View logs: `make logs`
- Access service containers: `make shell-<service>`


