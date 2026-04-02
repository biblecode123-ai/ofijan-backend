# Authentication

All teacher endpoints require a valid Bearer token obtained from the login endpoint.

---

## Login

Get an access token to use with all teacher endpoints.

```
POST /api/login
```

**Request Body:**
```json
{
  "email": "teacher@ofijan.com",
  "password": "password123"
}
```

**Response `200 OK`:**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Teacher User",
    "email": "teacher@ofijan.com",
    "role": "teacher"
  },
  "token": "1|abc123def456..."
}
```

**Errors:**
| Status | Description |
|--------|-------------|
| `401` | Invalid credentials |
| `429` | Too many attempts (rate limited: 5/min) |

---

## Using the Token

Include the token in the `Authorization` header for all subsequent requests:

```
Authorization: Bearer 1|abc123def456...
```

---

## Logout

```
POST /api/logout
```

**Response `200 OK`:**
```json
{
  "message": "Logged out successfully"
}
```
