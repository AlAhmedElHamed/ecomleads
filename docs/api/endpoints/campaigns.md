# Campaigns API Endpoints

## List Campaigns
```http
GET /api/v1/campaigns
```

### Query Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| page | integer | Page number for pagination |
| per_page | integer | Items per page (max: 100) |
| status | string | Filter by campaign status |
| platform | string | Filter by platform |
| date_from | date | Filter by start date |
| date_to | date | Filter by end date |
| quality_score | number | Filter by lead quality score |
| creative_type | string | Filter by creative type |

### Response
```json
{
    "data": [
        {
            "id": "uuid",
            "name": "string",
            "description": "string",
            "status": "string",
            "platform": "string",
            "budget": {
                "amount": "decimal",
                "currency": "string",
                "spent": "decimal",
                "remaining": "decimal"
            },
            "creative": {
                "type": "string",
                "template_id": "uuid",
                "assets": ["url"],
                "preview_url": "url"
            },
            "analytics": {
                "quality_score": "float",
                "conversion_rate": "float",
                "cost_per_lead": "decimal"
            },
            "start_date": "datetime",
            "end_date": "datetime",
            "metrics": {
                "impressions": "integer",
                "clicks": "integer",
                "conversions": "integer",
                "spend": "decimal"
            },
            "created_at": "datetime",
            "updated_at": "datetime"
        }
    ],
    "meta": {
        "current_page": 1,
        "total": 100,
        "per_page": 15
    }
}
```

## Create Campaign
```http
POST /api/v1/campaigns
```

### Request Body
```json
{
    "name": "string",
    "description": "string",
    "platform": "string",
    "budget": {
        "amount": "decimal",
        "currency": "string"
    },
    "start_date": "datetime",
    "end_date": "datetime",
    "targeting": {
        "locations": ["string"],
        "age_range": {
            "min": "integer",
            "max": "integer"
        },
        "interests": ["string"]
    }
}
```

## Update Campaign
```http
PUT /api/v1/campaigns/{id}
```

### Request Body
```json
{
    "name": "string",
    "description": "string",
    "status": "string",
    "budget": {
        "amount": "decimal",
        "currency": "string"
    }
}
```

## Delete Campaign
```http
DELETE /api/v1/campaigns/{id}
```

## Campaign Analytics
```http
GET /api/v1/campaigns/{id}/analytics
```

### Response
```json
{
    "quality_metrics": {
        "score": "float",
        "trend": "string",
        "factors": ["string"]
    },
    "performance": {
        "conversion_rate": "float",
        "cost_per_lead": "decimal",
        "roi": "float"
    },
    "trends": {
        "daily": [{
            "date": "date",
            "quality_score": "float",
            "conversions": "integer"
        }]
    }
}
```

## Campaign Creative
```http
GET /api/v1/campaigns/{id}/creative
```

### Response
```json
{
    "template": {
        "id": "uuid",
        "name": "string",
        "type": "string"
    },
    "assets": [{
        "url": "string",
        "type": "string",
        "platform": "string"
    }],
    "previews": [{
        "platform": "string",
        "url": "string",
        "status": "string"
    }]
}
```

## Error Responses

### 400 Bad Request
```json
{
    "error": "Validation failed",
    "details": {
        "name": ["The name field is required"]
    }
}
```

### 404 Not Found
```json
{
    "error": "Campaign not found"
}
```

### 403 Forbidden
```json
{
    "error": "Insufficient permissions to modify campaign"
}
```
