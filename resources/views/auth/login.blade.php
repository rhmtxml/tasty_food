@extends('layouts.auth')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="text-center mb-4" data-aos="fade-down">
    <h4 class="fw-bold">Selamat Datang</h4>
    <p class="text-muted small">Silakan login ke akun Anda</p>
</div>

<form method="POST" action="{{ route('login') }}" data-aos="fade-up" data-aos-delay="200">
    @csrf

    <div class="mb-3">
        <label class="form-label small fw-bold">Email Address</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
               placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label class="form-label small fw-bold">Password</label>
            <a href="#" class="small text-decoration-none" style="color: #0066ff;">Lupa Password?</a>
        </div>
        
        <div class="input-group">
            <input type="password" name="password" id="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-left: none;">
                <i class="bi bi-eye-slash" id="eyeIcon"></i>
            </button>
        </div>

        @error('password')
            <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
    </div>

    <button type="submit" class="btn btn-primary w-100 btn-auth text-uppercase shadow-sm mb-3">
        Login
    </button>

    {{-- TOMBOL LOGIN GOOGLE --}}
    <div class="position-relative my-4">
        <hr class="text-muted">
        <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 small text-muted text-uppercase">Atau</span>
    </div>

    <a href="{{ route('google.login') }}" class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center py-2 shadow-sm" style="border-radius: 8px; border-color: #dee2e6; transition: 0.3s;">
        <img src="https://www.gstatic.com/images/branding/product/1x/gmail_512dp.png" width="20" class="me-2" alt="Google">
        <span class="small fw-bold text-dark">Masuk dengan Google</span>
    </a>

    <div class="mt-4 text-center">
        <p class="small text-muted">Belum punya akun? 
            <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #0066ff;">Daftar</a>
        </p>
    </div>
</form>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            eyeIcon.classList.toggle('bi-eye');
            eyeIcon.classList.toggle('bi-eye-slash');
        });
    });
</script>

<style>
    .input-group .form-control { border-right: none; }
    .input-group .btn { border-color: #dee2e6; background-color: #fff; color: #6c757d; }
    .input-group .btn:hover { background-color: #f8f9fa; color: #0066ff; }
    .btn-auth { background-color: #000; border: none; font-weight: bold; padding: 12px; border-radius: 8px; }
    .btn-auth:hover { background-color: #333; }
    .btn-outline-dark:hover { background-color: #f8f9fa; border-color: #86b7fe; }
</style>
@endsection