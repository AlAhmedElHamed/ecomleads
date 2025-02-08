# Leads API Endpoints

## List Leads
```http
GET /api/v1/leads
```

### Query Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| page | integer | Page number for pagination |
| per_page | integer | Items per page (max: 100) |
| status | string | Filter by lead status |
| source | string | Filter by lead source |
| date_from | date | Filter by date range start |
| date_to | date | Filter by date range end |

### Response
```json
{
    "data": [
        {
            "id": "uuid",
            "first_name": "string",
            "last_name": "string",
            "email": "string",
            "phone": "string",
            "status": "string",
            "source": "string",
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

## Create Lead
```http
POST /api/v1/leads
```

### Request Body
```json
{
    "first_name": "string",
    "last_name": "string",
    "email": "string",
    "phone": "string",
    "source": "string",
    "custom_fields": {
        "field1": "value1",
        "field2": "value2"
    }
}
```

### Response
```json
{
    "data": {
        "id": "uuid",
        "first_name": "string",
        "last_name": "string",
        "email": "string",
        "phone": "string",
        "status": "new",
        "source": "string",
        "created_at": "datetime",
        "updated_at": "datetime"
    }
}
```

## Update Lead
```http
PUT /api/v1/leads/{id}
```

### Request Body
```json
{
    "first_name": "string",
    "last_name": "string",
    "email": "string",
    "phone": "string",
    "status": "string"
}
```

## Delete Lead
```http
DELETE /api/v1/leads/{id}
```

### Response
```json
{
    "message": "Lead deleted successfully"
}
```

## Bulk Operations

### Bulk Create
```http
POST /api/v1/leads/bulk
```

### Bulk Update
```http
PUT /api/v1/leads/bulk
```

### Bulk Delete
```http
DELETE /api/v1/leads/bulk
```

## Error Responses

### 400 Bad Request
```json
{
    "error": "Validation failed",
    "details": {
        "email": ["The email field is required"]
    }
}
```

### 404 Not Found
```json
{
    "error": "Lead not found"
}
```

### 429 Too Many Requests
```json
{
    "error": "Rate limit exceeded",
    "retry_after": 60
}
```
