#!/bin/bash

# Backup script for Laravel Microservice databases
# Usage: ./scripts/backup.sh

set -e

BACKUP_DIR="backups"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

echo "💾 Creating database backups..."

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Backup IAM database
echo "📦 Backing up IAM database..."
docker-compose exec -T iam-db mysqldump -u root -psecret iam > "$BACKUP_DIR/iam_${TIMESTAMP}.sql" || {
    echo "❌ Failed to backup IAM database"
    exit 1
}

# Backup Product database
echo "📦 Backing up Product database..."
docker-compose exec -T product-db mysqldump -u root -psecret product > "$BACKUP_DIR/product_${TIMESTAMP}.sql" || {
    echo "❌ Failed to backup Product database"
    exit 1
}

# Compress backups
echo "🗜️  Compressing backups..."
tar -czf "$BACKUP_DIR/backup_${TIMESTAMP}.tar.gz" -C "$BACKUP_DIR" "iam_${TIMESTAMP}.sql" "product_${TIMESTAMP}.sql"
rm "$BACKUP_DIR/iam_${TIMESTAMP}.sql" "$BACKUP_DIR/product_${TIMESTAMP}.sql"

# Keep only last 10 backups
echo "🧹 Cleaning old backups (keeping last 10)..."
ls -t "$BACKUP_DIR"/backup_*.tar.gz | tail -n +11 | xargs -r rm

echo ""
echo "✅ Backup completed successfully!"
echo "📁 Backup file: $BACKUP_DIR/backup_${TIMESTAMP}.tar.gz"
echo "📊 Backup size: $(du -h "$BACKUP_DIR/backup_${TIMESTAMP}.tar.gz" | cut -f1)"


