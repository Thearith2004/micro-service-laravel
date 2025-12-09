# API Documentation

## Base URL

- **Local**: `http://localhost:8000`
- **Staging**: `https://api-staging.example.com`
- **Production**: `https://api.example.com`

## Authentication

Most endpoints require JWT authentication. Include the token in the Authorization header:

```
Authorization: Bearer YOUR_JWT_TOKEN
```

## Response Format

All responses follow a consistent structure:

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {},
  "meta": {},
  "timestamp": "2025-11-15T10:00:00Z"
}
```

## Endpoints

### Categories

- `GET /api/v1/categories` - List categories
- `GET /api/v1/categories/{id}` - Get category
- `POST /api/v1/categories` - Create category (Protected)
- `PUT /api/v1/categories/{id}` - Update category (Protected)
- `DELETE /api/v1/categories/{id}` - Delete category (Protected)

### Products

- `GET /api/v1/products` - List products
- `GET /api/v1/products/featured` - Get featured products
- `GET /api/v1/products/{id}` - Get product
- `POST /api/v1/products` - Create product (Protected)
- `PUT /api/v1/products/{id}` - Update product (Protected)
- `DELETE /api/v1/products/{id}` - Delete product (Protected)

### Authentication

- `POST /api/v1/auth/login` - Login
- `POST /api/v1/auth/register` - Register
- `POST /api/v1/auth/logout` - Logout
- `GET /api/v1/auth/me` - Get current user

## Error Responses

```json
{
  "success": false,
  "message": "Error message",
  "error": "Detailed error information",
  "timestamp": "2025-11-15T10:00:00Z"
}
```


