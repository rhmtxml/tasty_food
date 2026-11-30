# API Endpoints Summary - Tasty Food Flutter

**Base URL:** `http://localhost:8000/api`

---

## 🔐 Authentication Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/auth/register` | ❌ | Register new user |
| POST | `/auth/login` | ❌ | Login (returns token) |
| GET | `/auth/user` | ✅ | Get current user |
| PUT | `/auth/profile` | ✅ | Update user profile |
| POST | `/auth/logout` | ✅ | Logout user |

---

## 📰 Berita (News) Endpoints

| Method | Endpoint | Auth | Parameters | Description |
|--------|----------|------|------------|-------------|
| GET | `/berita` | ❌ | limit, page, search | Get all berita |
| GET | `/berita/latest` | ❌ | limit | Get latest berita |
| GET | `/berita/{id}` | ❌ | - | Get berita detail |

---

## 🖼️ Galeri (Gallery) Endpoints

| Method | Endpoint | Auth | Parameters | Description |
|--------|----------|------|------------|-------------|
| GET | `/galeri` | ❌ | limit, page | Get all galeri |
| GET | `/galeri/featured` | ❌ | limit | Get featured galeri |
| GET | `/galeri/{id}` | ❌ | - | Get galeri detail |

---

## 📧 Kontak (Contact) Endpoints

### Public
| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/kontak` | ❌ | Send contact message |

### Admin Only
| Method | Endpoint | Auth | Parameters | Description |
|--------|----------|------|------------|-------------|
| GET | `/admin/kontak` | ✅ | limit, page | Get all contacts |
| GET | `/admin/kontak/{id}` | ✅ | - | Get contact detail |
| DELETE | `/admin/kontak/{id}` | ✅ | - | Delete contact |

---

## 🧪 Utility Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| GET | `/health` | ❌ | Health check |

---

## Request Headers

### For Authenticated Requests
```
Authorization: Bearer YOUR_API_TOKEN
Content-Type: application/json
```

### For Public Requests
```
Content-Type: application/json
```

---

## Example Requests

### 1. Register
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### 2. Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

### 3. Get User (with Token)
```bash
curl -X GET http://localhost:8000/api/auth/user \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 4. Get All Berita
```bash
curl -X GET "http://localhost:8000/api/berita?limit=10&page=1"
```

### 5. Search Berita
```bash
curl -X GET "http://localhost:8000/api/berita?limit=10&search=makanan"
```

### 6. Get Berita Detail
```bash
curl -X GET http://localhost:8000/api/berita/1
```

### 7. Get All Galeri
```bash
curl -X GET "http://localhost:8000/api/galeri?limit=12"
```

### 8. Send Contact
```bash
curl -X POST http://localhost:8000/api/kontak \
  -H "Content-Type: application/json" \
  -d '{
    "subject": "Pertanyaan",
    "name": "John Doe",
    "email": "john@example.com",
    "message": "Saya ingin menanyakan..."
  }'
```

### 9. Get Contacts (Admin)
```bash
curl -X GET "http://localhost:8000/api/admin/kontak?limit=20" \
  -H "Authorization: Bearer ADMIN_TOKEN"
```

---

## Response Format

All successful responses follow this format:
```json
{
  "status": true,
  "message": "Success message",
  "data": {
    // Response data here
  }
}
```

With pagination:
```json
{
  "status": true,
  "message": "Data retrieved",
  "data": [...],
  "pagination": {
    "total": 50,
    "per_page": 10,
    "current_page": 1,
    "last_page": 5
  }
}
```

Error response:
```json
{
  "status": false,
  "message": "Error message"
}
```

---

## Flutter Implementation Classes

### Models
- `UserModel` - User data
- `BeritaModel` - News data
- `GaleriModel` - Gallery data  
- `KontakModel` - Contact data

### Services
- `ApiService` - All API calls
- `DioService` - Alternative with Dio library

See `FLUTTER_INTEGRATION_GUIDE.md` for complete implementations.

---

## Authentication Flow

1. User registers with `/auth/register`
2. User logs in with `/auth/login` → receive `token`
3. Save token in Secure Storage
4. Include token in all protected request headers
5. Use token for `/auth/user`, `/auth/profile`, `/admin/kontak` etc.
6. On 401 response → clear token and redirect to login

---

## Query Parameters

### Pagination
```
?limit=10&page=2
```

### Search
```
?search=keyword
```

### Combined
```
?limit=20&page=1&search=resep
```

---

## Status Codes Reference

| Code | Meaning | Common Case |
|------|---------|------------|
| 200 | OK | Successful GET/PUT |
| 201 | Created | Successful POST |
| 400 | Bad Request | Invalid input format |
| 401 | Unauthorized | Missing/invalid token |
| 403 | Forbidden | Not admin (for admin endpoints) |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable | Validation error |
| 500 | Server Error | Server-side issue |

---

## Files Created

```
app/Http/Controllers/Api/
├── AuthController.php
├── NewsController.php
├── GalleryController.php
└── ContactController.php

database/migrations/
└── 2026_06_19_000000_create_personal_access_tokens_table.php

routes/
└── api.php

Documentation/
├── API_DOCUMENTATION.md
├── FLUTTER_INTEGRATION_GUIDE.md
├── SETUP_API.md
└── API_ENDPOINTS_SUMMARY.md (this file)
```

---

## Testing Checklist

- [ ] Health check endpoint responds
- [ ] Can register new user
- [ ] Can login and get token
- [ ] Can get user profile with token
- [ ] Can get berita list
- [ ] Can get berita detail
- [ ] Can get galeri list
- [ ] Can get galeri detail
- [ ] Can send contact message
- [ ] Can get contact list (as admin)
- [ ] Token validation works (401 on invalid token)

---

## Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| 404 on `/api/` endpoints | Check `routes/api.php` exists and is loaded |
| 401 Unauthorized | Verify token is in `Authorization: Bearer TOKEN` header |
| CORS Error | Install `laravel/cors` and configure `config/cors.php` |
| Model not found | Verify model exists in `app/Models/` |
| 500 Server Error | Check Laravel logs in `storage/logs/` |

---

## Performance Tips

1. Use pagination with reasonable limits (default 10-20)
2. Cache frequently accessed data (berita/galeri)
3. Implement lazy loading for galleries
4. Use search feature to reduce data transfer
5. Consider implementing database indexes for search

---

Generated: 2026-06-19
Last Updated: 2026-06-19
