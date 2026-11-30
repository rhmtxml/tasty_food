# API Documentation - Tasty Food App

## Base URL
```
http://localhost:8000/api
```

---

## Authentication Endpoints

### 1. Register User
**POST** `/auth/register`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Success Response (201):**
```json
{
  "status": true,
  "message": "User registered successfully",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

---

### 2. Login User
**POST** `/auth/login`

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "Login successful",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    "token": "YOUR_API_TOKEN_HERE"
  }
}
```

**Save token ini di Flutter untuk request berikutnya!**

---

### 3. Get User Profile
**GET** `/auth/user`

**Headers:**
```
Authorization: Bearer YOUR_API_TOKEN
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "User data retrieved",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user"
  }
}
```

---

### 4. Update User Profile
**PUT** `/auth/profile`

**Headers:**
```
Authorization: Bearer YOUR_API_TOKEN
```

**Request Body:**
```json
{
  "name": "Jane Doe",
  "email": "jane@example.com"
}
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "Profile updated successfully",
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com"
  }
}
```

---

### 5. Logout User
**POST** `/auth/logout`

**Headers:**
```
Authorization: Bearer YOUR_API_TOKEN
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "Logged out successfully"
}
```

---

## Berita (News) Endpoints

### 6. Get All Berita
**GET** `/berita?limit=10&search=makanan`

**Query Parameters:**
- `limit` (optional): Jumlah data per halaman (default: 10)
- `search` (optional): Cari berdasarkan title atau content

**Success Response (200):**
```json
{
  "status": true,
  "message": "Berita retrieved successfully",
  "data": [
    {
      "id": 1,
      "title": "Resep Soto Ayam",
      "content": "Soto ayam adalah...",
      "image": "https://...",
      "created_at": "2026-04-15T10:30:00",
      "updated_at": "2026-04-15T10:30:00"
    },
    {
      "id": 2,
      "title": "Tips Memasak Rendang",
      "content": "Rendang adalah...",
      "image": "https://...",
      "created_at": "2026-04-14T09:15:00",
      "updated_at": "2026-04-14T09:15:00"
    }
  ],
  "pagination": {
    "total": 50,
    "per_page": 10,
    "current_page": 1,
    "last_page": 5,
    "from": 1,
    "to": 10
  }
}
```

---

### 7. Get Latest Berita
**GET** `/berita/latest?limit=5`

**Query Parameters:**
- `limit` (optional): Jumlah data (default: 5)

**Success Response (200):**
```json
{
  "status": true,
  "message": "Latest berita retrieved",
  "data": [
    {
      "id": 1,
      "title": "Resep Soto Ayam",
      "content": "Soto ayam adalah...",
      "image": "https://...",
      "created_at": "2026-04-15T10:30:00",
      "updated_at": "2026-04-15T10:30:00"
    }
  ]
}
```

---

### 8. Get Detail Berita
**GET** `/berita/{id}`

**URL Parameter:**
- `id`: ID dari berita

**Success Response (200):**
```json
{
  "status": true,
  "message": "Berita detail retrieved",
  "data": {
    "id": 1,
    "title": "Resep Soto Ayam",
    "content": "Soto ayam adalah salah satu makanan tradisional Indonesia yang populer...",
    "image": "https://...",
    "created_at": "2026-04-15T10:30:00",
    "updated_at": "2026-04-15T10:30:00"
  }
}
```

---

## Galeri (Gallery) Endpoints

### 9. Get All Galeri
**GET** `/galeri?limit=12`

**Query Parameters:**
- `limit` (optional): Jumlah data per halaman (default: 12)

**Success Response (200):**
```json
{
  "status": true,
  "message": "Galeri retrieved successfully",
  "data": [
    {
      "id": 1,
      "image": "https://...",
      "created_at": "2026-04-15T10:30:00",
      "updated_at": "2026-04-15T10:30:00"
    }
  ],
  "pagination": {
    "total": 50,
    "per_page": 12,
    "current_page": 1,
    "last_page": 5,
    "from": 1,
    "to": 12
  }
}
```

---

### 10. Get Featured Galeri
**GET** `/galeri/featured?limit=6`

**Query Parameters:**
- `limit` (optional): Jumlah data (default: 6)

**Success Response (200):**
```json
{
  "status": true,
  "message": "Featured galeri retrieved",
  "data": [
    {
      "id": 1,
      "image": "https://...",
      "created_at": "2026-04-15T10:30:00"
    }
  ]
}
```

---

### 11. Get Detail Galeri
**GET** `/galeri/{id}`

**URL Parameter:**
- `id`: ID dari galeri

**Success Response (200):**
```json
{
  "status": true,
  "message": "Galeri detail retrieved",
  "data": {
    "id": 1,
    "image": "https://...",
    "created_at": "2026-04-15T10:30:00"
  }
}
```

---

## Kontak (Contact) Endpoints

### 12. Send Contact Message (Public)
**POST** `/kontak`

**Request Body:**
```json
{
  "subject": "Pertanyaan Resep",
  "name": "John Doe",
  "email": "john@example.com",
  "message": "Saya ingin menanyakan tentang..."
}
```

**Success Response (201):**
```json
{
  "status": true,
  "message": "Kontak berhasil dikirim",
  "data": {
    "id": 1,
    "subject": "Pertanyaan Resep",
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

---

### 13. Get All Kontak (Admin Only)
**GET** `/admin/kontak?limit=20`

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
```

**Query Parameters:**
- `limit` (optional): Jumlah data per halaman (default: 20)

**Success Response (200):**
```json
{
  "status": true,
  "message": "Kontak retrieved successfully",
  "data": [
    {
      "id": 1,
      "subject": "Pertanyaan",
      "name": "John Doe",
      "email": "john@example.com",
      "message": "...",
      "created_at": "2026-04-15T10:30:00"
    }
  ],
  "pagination": {
    "total": 50,
    "per_page": 20,
    "current_page": 1,
    "last_page": 3
  }
}
```

---

### 14. Get Detail Kontak (Admin Only)
**GET** `/admin/kontak/{id}`

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "Kontak detail retrieved",
  "data": {
    "id": 1,
    "subject": "Pertanyaan",
    "name": "John Doe",
    "email": "john@example.com",
    "message": "Saya ingin menanyakan tentang...",
    "created_at": "2026-04-15T10:30:00"
  }
}
```

---

### 15. Delete Kontak (Admin Only)
**DELETE** `/admin/kontak/{id}`

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
```

**Success Response (200):**
```json
{
  "status": true,
  "message": "Kontak deleted successfully"
}
```

---

## Error Responses

### Validation Error (422)
```json
{
  "status": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

### Unauthorized (401)
```json
{
  "status": false,
  "message": "Invalid credentials"
}
```

### Forbidden (403)
```json
{
  "status": false,
  "message": "Unauthorized - Admin only"
}
```

### Not Found (404)
```json
{
  "status": false,
  "message": "Berita not found"
}
```

### Server Error (500)
```json
{
  "status": false,
  "message": "Error: [error message]"
}
```

---

## Implementation Notes for Flutter

### 1. Simpan Token dari Login
```dart
final response = await http.post(
  Uri.parse('$baseUrl/auth/login'),
  body: {
    'email': email,
    'password': password,
  },
);

final data = json.decode(response.body);
final token = data['data']['token'];

// Simpan di Secure Storage
await secureStorage.write(key: 'auth_token', value: token);
```

### 2. Gunakan Token untuk Request Authenticated
```dart
final headers = {
  'Authorization': 'Bearer $token',
  'Content-Type': 'application/json',
};

final response = await http.get(
  Uri.parse('$baseUrl/auth/user'),
  headers: headers,
);
```

### 3. Pagination
Gunakan parameter `limit` dan check `pagination` object untuk implementasi infinite scroll:
```dart
// Halaman 1
/berita?limit=10&page=1

// Check lastPage dari response
if (currentPage < pagination['last_page']) {
  // Ada data lagi
}
```

### 4. Handle Token Expiry
Jika dapat response 401 (Unauthorized), clear token dan redirect ke login:
```dart
if (response.statusCode == 401) {
  // Clear token
  await secureStorage.delete(key: 'auth_token');
  // Navigate to Login
}
```

---

## Health Check
**GET** `/health`

**Response:**
```json
{
  "status": true,
  "message": "API is running"
}
```

---

## Notes
- Semua response diwrap dalam object dengan `status` dan `message`
- Gunakan HTTP status codes yang sesuai (201 untuk create, 200 untuk success, 4xx untuk error)
- Token harus dikirim di header dengan format: `Authorization: Bearer TOKEN`
- Semua data sensitif (password) tidak dikirim di response
