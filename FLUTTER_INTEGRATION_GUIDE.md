# Flutter Integration Guide

## Setup

### 1. Install Required Packages
```bash
flutter pub add http
flutter pub add shared_preferences
flutter pub add flutter_secure_storage
flutter pub add dio  # Alternative to http (recommended)
```

### 2. Create API Service Class

**lib/services/api_service.dart**
```dart
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class ApiService {
  // Untuk Flutter web di Chrome (sama mesin dengan server Laravel):
  // gunakan localhost.
  static const String baseUrl = 'http://localhost:8000/api';
  final FlutterSecureStorage _secureStorage = const FlutterSecureStorage();

  // Penting: setiap request JSON harus mengirim header Accept untuk
  // memastikan server Laravel mengembalikan response JSON, bukan HTML.
  static const Map<String, String> defaultHeaders = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  // =====================
  // AUTHENTICATION
  // =====================

  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/auth/register'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        }),
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/auth/login'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'email': email,
          'password': password,
        }),
      );

      final data = jsonDecode(response.body);

      // Save token if login successful
      if (data['status'] == true) {
        await _secureStorage.write(
          key: 'auth_token',
          value: data['data']['token'],
        );
      }

      return data;
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getUser() async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');

      final response = await http.get(
        Uri.parse('$baseUrl/auth/user'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      if (response.statusCode == 401) {
        await logout();
      }

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> updateProfile({
    String? name,
    String? email,
  }) async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');
      final body = <String, dynamic>{};

      if (name != null) body['name'] = name;
      if (email != null) body['email'] = email;

      final response = await http.put(
        Uri.parse('$baseUrl/auth/profile'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
        body: jsonEncode(body),
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<void> logout() async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');

      await http.post(
        Uri.parse('$baseUrl/auth/logout'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      await _secureStorage.delete(key: 'auth_token');
    } catch (e) {
      await _secureStorage.delete(key: 'auth_token');
    }
  }

  // =====================
  // BERITA
  // =====================

  Future<Map<String, dynamic>> getBerita({
    int limit = 10,
    int page = 1,
    String search = '',
  }) async {
    try {
      String url = '$baseUrl/berita?limit=$limit&page=$page';
      if (search.isNotEmpty) {
        url += '&search=$search';
      }

      final response = await http.get(Uri.parse(url));
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getBeritaLatest({int limit = 5}) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/berita/latest?limit=$limit'),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getBeritaDetail(int id) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/berita/$id'),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  // =====================
  // GALERI
  // =====================

  Future<Map<String, dynamic>> getGaleri({
    int limit = 12,
    int page = 1,
  }) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/galeri?limit=$limit&page=$page'),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getGaleriFeatured({int limit = 6}) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/galeri/featured?limit=$limit'),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getGaleriDetail(int id) async {
    try {
      final response = await http.get(
        Uri.parse('$baseUrl/galeri/$id'),
      );
      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  // =====================
  // KONTAK
  // =====================

  Future<Map<String, dynamic>> sendContact({
    required String subject,
    required String name,
    required String email,
    required String message,
  }) async {
    try {
      final response = await http.post(
        Uri.parse('$baseUrl/kontak'),
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({
          'subject': subject,
          'name': name,
          'email': email,
          'message': message,
        }),
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  // =====================
  // ADMIN - KONTAK
  // =====================

  Future<Map<String, dynamic>> getKontakList({
    int limit = 20,
    int page = 1,
  }) async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');

      final response = await http.get(
        Uri.parse('$baseUrl/admin/kontak?limit=$limit&page=$page'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> getKontakDetail(int id) async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');

      final response = await http.get(
        Uri.parse('$baseUrl/admin/kontak/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  Future<Map<String, dynamic>> deleteKontak(int id) async {
    try {
      final token = await _secureStorage.read(key: 'auth_token');

      final response = await http.delete(
        Uri.parse('$baseUrl/admin/kontak/$id'),
        headers: {
          'Authorization': 'Bearer $token',
          'Content-Type': 'application/json',
        },
      );

      return jsonDecode(response.body);
    } catch (e) {
      return {'status': false, 'message': 'Error: ${e.toString()}'};
    }
  }

  // =====================
  // HELPER
  // =====================

  Future<String?> getToken() async {
    return await _secureStorage.read(key: 'auth_token');
  }

  Future<bool> isTokenExpired() async {
    final token = await _secureStorage.read(key: 'auth_token');
    return token == null;
  }
}
```

### 3. Create Models

**lib/models/user_model.dart**
```dart
class UserModel {
  final int id;
  final String name;
  final String email;
  final String role;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    required this.role,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      role: json['role'],
    );
  }
}
```

**lib/models/berita_model.dart**
```dart
class BeritaModel {
  final int id;
  final String title;
  final String content;
  final String? image;
  final DateTime createdAt;

  BeritaModel({
    required this.id,
    required this.title,
    required this.content,
    this.image,
    required this.createdAt,
  });

  factory BeritaModel.fromJson(Map<String, dynamic> json) {
    return BeritaModel(
      id: json['id'],
      title: json['title'],
      content: json['content'],
      image: json['image'],
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
```

**lib/models/galeri_model.dart**
```dart
class GaleriModel {
  final int id;
  final String image;
  final DateTime createdAt;

  GaleriModel({
    required this.id,
    required this.image,
    required this.createdAt,
  });

  factory GaleriModel.fromJson(Map<String, dynamic> json) {
    return GaleriModel(
      id: json['id'],
      image: json['image'],
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
```

**lib/models/kontak_model.dart**
```dart
class KontakModel {
  final int id;
  final String subject;
  final String name;
  final String email;
  final String message;
  final DateTime createdAt;

  KontakModel({
    required this.id,
    required this.subject,
    required this.name,
    required this.email,
    required this.message,
    required this.createdAt,
  });

  factory KontakModel.fromJson(Map<String, dynamic> json) {
    return KontakModel(
      id: json['id'],
      subject: json['subject'],
      name: json['name'],
      email: json['email'],
      message: json['message'],
      createdAt: DateTime.parse(json['created_at']),
    );
  }
}
```

### 4. Usage Example

**lib/screens/login_screen.dart**
```dart
import 'package:flutter/material.dart';
import '../services/api_service.dart';

class LoginScreen extends StatefulWidget {
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final apiService = ApiService();
  final emailController = TextEditingController();
  final passwordController = TextEditingController();
  bool isLoading = false;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Login')),
      body: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            TextField(
              controller: emailController,
              decoration: const InputDecoration(
                labelText: 'Email',
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: passwordController,
              obscureText: true,
              decoration: const InputDecoration(
                labelText: 'Password',
                border: OutlineInputBorder(),
              ),
            ),
            const SizedBox(height: 24),
            ElevatedButton(
              onPressed: isLoading ? null : _handleLogin,
              child: isLoading
                  ? const CircularProgressIndicator()
                  : const Text('Login'),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _handleLogin() async {
    setState(() => isLoading = true);

    final response = await apiService.login(
      email: emailController.text,
      password: passwordController.text,
    );

    setState(() => isLoading = false);

    if (response['status'] == true) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Login Successful')),
      );
      // Navigate to home
    } else {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text(response['message'])),
      );
    }
  }

  @override
  void dispose() {
    emailController.dispose();
    passwordController.dispose();
    super.dispose();
  }
}
```

### 5. Dio Alternative (Recommended)

**lib/services/dio_service.dart**
```dart
import 'package:dio/dio.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

class DioService {
  static const String baseUrl = 'http://YOUR_SERVER_IP:8000/api';
  final Dio _dio = Dio();
  final FlutterSecureStorage _secureStorage = const FlutterSecureStorage();

  DioService() {
    _dio.options.baseUrl = baseUrl;
    _dio.interceptors.add(
      InterceptorsWrapper(
        onRequest: (options, handler) async {
          final token = await _secureStorage.read(key: 'auth_token');
          if (token != null) {
            options.headers['Authorization'] = 'Bearer $token';
          }
          return handler.next(options);
        },
        onError: (error, handler) {
          if (error.response?.statusCode == 401) {
            _secureStorage.delete(key: 'auth_token');
            // Redirect to login
          }
          return handler.next(error);
        },
      ),
    );
  }

  Future<Response> get(String path) => _dio.get(path);
  Future<Response> post(String path, {required Map<String, dynamic> data}) =>
      _dio.post(path, data: data);
  Future<Response> put(String path, {required Map<String, dynamic> data}) =>
      _dio.put(path, data: data);
  Future<Response> delete(String path) => _dio.delete(path);
}
```

---

## Testing

Gunakan Postman atau Thunder Client untuk test API sebelum integrate ke Flutter:

1. **Test Register**: POST `/auth/register` dengan body
2. **Test Login**: POST `/auth/login` untuk mendapatkan token
3. **Test Protected Route**: GET `/auth/user` dengan Authorization header
4. **Copy token** dari login response dan gunakan di header request berikutnya

---

## Network Configuration (Android)

Pastikan di `android/app/src/main/AndroidManifest.xml`:
```xml
<uses-permission android:name="android.permission.INTERNET" />
```

Dan di `android/app/build.gradle`:
```gradle
android {
  compileSdkVersion 33
  // ...
}
```

---

## Network Configuration (iOS)

Pastikan di `ios/Podfile` minimum deployment target adalah 11.0 atau lebih tinggi.

---

## Tips

1. Simpan token di Secure Storage, bukan SharedPreferences
2. Implement token refresh mechanism jika token expired
3. Gunakan BLoC atau Provider untuk state management
4. Cache data lokal untuk offline support
5. Handle network errors dengan graceful error handling
6. Implement rate limiting untuk login attempts
