# Tasty Food API - Setup Instructions

## Prerequisites
- PHP 8.3+
- Composer
- Laravel 13.x
- MySQL/SQLite Database
- Node.js (for Vite)

---

## Installation Steps

### 1. Install Laravel Sanctum (untuk API Token Authentication)

Jalankan command berikut di terminal project:

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 2. Run Migrations

```bash
php artisan migrate
```

Ini akan membuat table `personal_access_tokens` yang diperlukan untuk API authentication.

### 3. Update User Model

File: `app/Models/User.php` - tambahkan trait `HasApiTokens`:

```php
<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
// ... imports lainnya

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    // ... rest of code
}
```

### 4. Verify Routes

Pastikan `routes/api.php` sudah ada dengan content dari file yang dibuat. 

Check file:
```bash
cat routes/api.php
```

### 5. Test API

Pastikan server Laravel sedang running:

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

---

## Testing Endpoints

### Gunakan Postman atau Thunder Client

#### 1. Test Health Check
```
GET http://localhost:8000/api/health
```

Expected Response:
```json
{
  "status": true,
  "message": "API is running"
}
```

#### 2. Test Register
```
POST http://localhost:8000/api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### 3. Test Login
```
POST http://localhost:8000/api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

Copy the `token` dari response.

#### 4. Test Protected Route (Get User)
```
GET http://localhost:8000/api/auth/user
Authorization: Bearer {PASTE_TOKEN_HERE}
```

#### 5. Test Get Berita
```
GET http://localhost:8000/api/berita?limit=10
```

#### 6. Test Get Galeri
```
GET http://localhost:8000/api/galeri?limit=12
```

#### 7. Test Send Contact
```
POST http://localhost:8000/api/kontak
Content-Type: application/json

{
  "subject": "Test",
  "name": "John Doe",
  "email": "john@example.com",
  "message": "This is a test message"
}
```

---

## Configuration Files Already Updated

### 1. Routes
- ✅ `routes/api.php` - API endpoints configured

### 2. Controllers
- ✅ `app/Http/Controllers/Api/AuthController.php`
- ✅ `app/Http/Controllers/Api/NewsController.php`
- ✅ `app/Http/Controllers/Api/GalleryController.php`
- ✅ `app/Http/Controllers/Api/ContactController.php`

### 3. Migrations
- ✅ `database/migrations/2026_06_19_000000_create_personal_access_tokens_table.php`

### 4. Documentation
- ✅ `API_DOCUMENTATION.md`
- ✅ `FLUTTER_INTEGRATION_GUIDE.md`

---

## Environment Setup

Pastikan `.env` file sudah dikonfigurasi dengan benar:

```
APP_NAME="Tasty Food"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tasty_food
DB_USERNAME=root
DB_PASSWORD=
```

---

## CORS Configuration (Jika Flutter Running di Port Berbeda)

Jika Flutter dev server di port yang berbeda, tambahkan di `config/cors.php`:

```php
'allowed_origins' => [
    'http://localhost:8000',
    'http://localhost:3000',
    'http://127.0.0.1:8000',
],
```

Atau install Cors package:
```bash
composer require fruitcake/laravel-cors
```

---

## Useful Commands

### Start Development Server
```bash
php artisan serve
```

### Run Migrations
```bash
php artisan migrate
```

### Reset Database
```bash
php artisan migrate:fresh
```

### Tinker REPL (untuk testing)
```bash
php artisan tinker
```

Contoh di Tinker:
```
>>> $user = User::first();
>>> $token = $user->createToken('auth_token')->plainTextToken;
>>> echo $token;
```

### View All Routes
```bash
php artisan route:list --path=api
```

---

## Troubleshooting

### 1. Token Not Working
- Pastikan Sanctum sudah installed: `composer show | grep sanctum`
- Pastikan migration sudah dijalankan: check `personal_access_tokens` table exist
- Pastikan User model punya `HasApiTokens` trait

### 2. CORS Error saat Flutter Request
- Pastikan CORS middleware configured
- Check `config/cors.php` atau install CORS package

### 3. 401 Unauthorized
- Pastikan token di request header
- Format: `Authorization: Bearer YOUR_TOKEN`
- Pastikan token belum expired

### 4. Model Not Found
- Pastikan models ada di `app/Models/`
- Check namespace: `namespace App\Models;`

---

## Production Deployment

### 1. Set APP_ENV to production
```
APP_ENV=production
APP_DEBUG=false
```

### 2. Generate key (jika belum)
```bash
php artisan key:generate
```

### 3. Run migrations on production
```bash
php artisan migrate --force
```

### 4. Clear caches
```bash
php artisan config:cache
php artisan route:cache
```

---

## API Response Status Codes

| Code | Meaning |
|------|---------|
| 200 | OK - Request successful |
| 201 | Created - Resource created successfully |
| 400 | Bad Request - Invalid input |
| 401 | Unauthorized - Missing or invalid token |
| 403 | Forbidden - Not allowed (e.g., non-admin accessing admin endpoint) |
| 404 | Not Found - Resource doesn't exist |
| 422 | Unprocessable Entity - Validation error |
| 500 | Internal Server Error - Server error |

---

## Next Steps for Flutter Development

1. ✅ Setup API endpoints (done)
2. ✅ Create API documentation (done)
3. ✅ Create Flutter integration guide (done)
4. Setup Flutter project with ApiService class (see FLUTTER_INTEGRATION_GUIDE.md)
5. Implement authentication flow
6. Create screens untuk Berita, Galeri, Kontak
7. Implement offline caching dengan Hive/SQLite
8. Add state management (BLoC/Provider)
9. Setup error handling dan retry logic
10. Test di emulator/device

---

## Support

- Documentation: `API_DOCUMENTATION.md`
- Flutter Guide: `FLUTTER_INTEGRATION_GUIDE.md`
- API Models: Check `app/Models/` directory
- Controllers: Check `app/Http/Controllers/Api/` directory

---

## Quick Start Command

```bash
# 1. Install dependencies
composer require laravel/sanctum

# 2. Publish Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# 3. Run migrations
php artisan migrate

# 4. Start server
php artisan serve

# 5. Test API (di terminal lain)
curl http://localhost:8000/api/health
```
