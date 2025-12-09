# Deployment Guide

## Prerequisites

- Docker & Docker Compose installed
- Sufficient system resources
- Network access to required services

## Local Deployment

```bash
# Start all services
make up

# Or use the start script
./scripts/start.sh
```

## Staging Deployment

```bash
# Deploy to staging
./scripts/deploy.sh staging
```

## Production Deployment

```bash
# Deploy to production
./scripts/deploy.sh production
```

## Health Checks

After deployment, verify services are running:

```bash
# Check container status
make ps

# Check API Gateway
curl http://localhost:8000/up

# Check IAM Service
curl http://localhost:8001/up

# Check Product Service
curl http://localhost:8002/up
```

## Rollback

If deployment fails:

```bash
# Stop all services
make down

# Restore from backup
./scripts/restore.sh <backup-file>
```


