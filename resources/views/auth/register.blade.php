@extends('layouts.auth')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="text-center mb-4" data-aos="fade-down">
    <h4 class="fw-bold">Buat Akun Baru</h4>
    <p class="text-muted small">Daftar untuk menikmati layanan Tasty Food</p>
</div>

<form method="POST" action="{{ route('register') }}" data-aos="zoom-in" data-aos-delay="200">
    @csrf

    <div class="mb-3">
        <label class="form-label small fw-bold">Nama Lengkap</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
               placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
        @error('name')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold">Email Address</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
               placeholder="nama@email.com" value="{{ old('email') }}" required>
        @error('email')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
               placeholder="Minimal 8 karakter" required>
        @error('password')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label class="form-label small fw-bold">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" 
               placeholder="Ulangi password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100 btn-auth text-uppercase shadow-sm">
        Daftar Sekarang
    </button>

    <div class="mt-4 text-center">
        <p class="small text-muted">Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #0066ff;">Login di sini</a>
        </p>
    </div>
</form>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>

<style>
    .btn-auth { background-color: #000; border: none; font-weight: bold; padding: 12px; border-radius: 8px; color: #fff; }
    .btn-auth:hover { background-color: #333; color: #fff; }
</style>
@endsection