# API Documentation

## Overview
The EcomLead API provides RESTful endpoints for managing leads, campaigns, analytics, and integrations. All endpoints follow REST principles and return JSON responses.

## Authentication
All API requests require authentication using Laravel Sanctum tokens. Include the token in the Authorization header:
```
Authorization: Bearer <your-token>
```

## Available Endpoints

### Lead Management
- `GET /api/leads` - List all leads
- `POST /api/leads` - Create new lead
- `GET /api/leads/{id}` - Get lead details
- `PUT /api/leads/{id}` - Update lead
- `DELETE /api/leads/{id}` - Delete lead
- `GET /api/leads/search` - Search leads with Meilisearch

### Campaign Management
- `GET /api/campaigns` - List campaigns
- `POST /api/campaigns` - Create campaign
- `GET /api/campaigns/{id}` - Get campaign details
- `PUT /api/campaigns/{id}` - Update campaign
- `DELETE /api/campaigns/{id}` - Delete campaign
- `POST /api/campaigns/{id}/ab-test` - Create A/B test

### Analytics
- `GET /api/analytics/performance` - Get performance metrics
- `GET /api/analytics/roi` - Get ROI analysis
- `GET /api/analytics/quality` - Get quality metrics
- `GET /api/analytics/export` - Export analytics data

### Creative Assets
- `POST /api/creative/image` - Upload image
- `POST /api/creative/video` - Upload video
- `GET /api/creative/templates` - List templates
- `POST /api/creative/templates` - Create template

### Integration
- `POST /api/webhooks/instapay` - Payment webhook endpoint
- `GET /api/social/facebook` - Facebook integration
- `POST /api/support/tickets` - Create support ticket

## Response Format
All API responses follow this structure:
```json
{
    "success": true,
    "data": {
        // Response data
    },
    "meta": {
        "pagination": {
            "current_page": 1,
            "total": 100,
            "per_page": 15
        }
    }
}
```

## Error Handling
Errors follow a consistent format:
```json
{
    "success": false,
    "error": {
        "code": "ERROR_CODE",
        "message": "Human readable message",
        "details": {}
    }
}
```

## Rate Limiting
API requests are limited to:
- 60 requests per minute for authenticated users
- 30 requests per minute for guest users

## Webhooks
Implement webhook endpoints for:
- Payment processing
- Lead updates
- Campaign status changes
- Integration events

## Security
- All endpoints use HTTPS
- API tokens required for authentication
- CORS policies implemented
- Rate limiting enforced
- Input validation on all endpoints

## SDKs & Integration
Official SDKs available for:
- PHP
- JavaScript
- Python
- Ruby

## Best Practices
1. Use appropriate HTTP methods
2. Implement proper error handling
3. Cache responses when possible
4. Handle rate limits appropriately
5. Validate all input
6. Follow security guidelines
