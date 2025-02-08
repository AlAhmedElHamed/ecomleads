# Error Handling Guide

## Error Response Format

All API errors follow a consistent format:

```json
{
    "error": {
        "code": "string",
        "message": "string",
        "details": {}
    }
}
```

## HTTP Status Codes

| Status Code | Description |
|-------------|-------------|
| 400 | Bad Request - Invalid input parameters |
| 401 | Unauthorized - Invalid or missing API key |
| 403 | Forbidden - Insufficient permissions |
| 404 | Not Found - Resource doesn't exist |
| 422 | Unprocessable Entity - Validation failed |
| 429 | Too Many Requests - Rate limit exceeded |
| 500 | Internal Server Error |
| 503 | Service Unavailable |

## Common Error Codes

### Authentication Errors
- `AUTH001`: Invalid API key
- `AUTH002`: Expired API key
- `AUTH003`: API key not found
- `AUTH004`: Invalid scope

### Validation Errors
- `VAL001`: Required field missing
- `VAL002`: Invalid field format
- `VAL003`: Invalid date range
- `VAL004`: Invalid enum value

### Resource Errors
- `RES001`: Resource not found
- `RES002`: Resource already exists
- `RES003`: Resource locked
- `RES004`: Resource deleted

### Rate Limiting
- `RAT001`: Rate limit exceeded
- `RAT002`: Concurrent request limit exceeded

## Error Handling Best Practices

### Retry Strategy
1. Implement exponential backoff
2. Add jitter to prevent thundering herd
3. Set maximum retry attempts
4. Only retry idempotent operations

```javascript
async function retryRequest(fn, maxAttempts = 3) {
    for (let attempt = 1; attempt <= maxAttempts; attempt++) {
        try {
            return await fn();
        } catch (error) {
            if (!isRetryable(error) || attempt === maxAttempts) {
                throw error;
            }
            await delay(Math.min(1000 * Math.pow(2, attempt - 1), 10000));
        }
    }
}
```

### Error Recovery
1. Log all errors with context
2. Implement circuit breakers
3. Use fallback mechanisms
4. Monitor error rates

### Validation
1. Validate input before making requests
2. Handle validation errors gracefully
3. Provide clear error messages
4. Support field-level validation

## Examples

### Authentication Error
```json
{
    "error": {
        "code": "AUTH001",
        "message": "Invalid API key provided",
        "details": {
            "key": "The provided API key is not valid"
        }
    }
}
```

### Validation Error
```json
{
    "error": {
        "code": "VAL001",
        "message": "Validation failed",
        "details": {
            "email": ["The email field is required"],
            "phone": ["Invalid phone number format"]
        }
    }
}
```

### Rate Limit Error
```json
{
    "error": {
        "code": "RAT001",
        "message": "Rate limit exceeded",
        "details": {
            "retry_after": 60,
            "limit": 1000,
            "remaining": 0,
            "reset": "2025-01-21T13:00:00Z"
        }
    }
}
```
