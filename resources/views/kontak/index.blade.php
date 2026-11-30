@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* --- TAMPILAN DESKTOP (DEFAULT) --- */
    .hero-kontak {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('{{ asset("assets/img/img-4-2000x2000.png") }}');
        background-size: cover; 
        background-position: center;
        height: 400px; 
        display: flex; 
        align-items: center; 
        color: white;
        margin-top: -100px; 
        padding-top: 100px;
    }
    .hero-kontak h1 { font-weight: 800; color: white !important; }

    .form-control {
        border-radius: 10px;
        padding: 15px;
        border: 1px solid #ced4da;
        margin-bottom: 20px;
    }
    .btn-kirim {
        background: #000; 
        color: #fff;
        width: 100%; 
        padding: 15px;
        font-weight: bold; 
        border-radius: 10px;
        text-transform: uppercase;
        border: none;
        transition: 0.3s;
    }
    .btn-kirim:hover {
        background: #333;
        color: #fff;
    }
    .contact-info-icon {
        background: #000; 
        color: #fff;
        width: 60px; 
        height: 60px;
        display: flex; 
        align-items: center; 
        justify-content: center;
        border-radius: 50%; 
        margin: 0 auto 15px;
        font-size: 24px;
    }
    .map-container {
        height: 450px; 
        width: 100%;
        border-radius: 15px; 
        overflow: hidden;
    }
    .nav-link, .navbar-brand { color: white !important; }

    /* --- TAMPILAN MOBILE (KHUSUS LAYAR KECIL) --- */
    @media (max-width: 767.98px) {
        .hero-kontak {
            height: 250px;
            margin-top: -80px;
            padding-top: 80px;
            text-align: center;
        }
        .hero-kontak h1 { font-size: 2rem; }
        
        .section-title {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 30px !important;
        }

        /* Paksa icon tetap ke kanan (horizontal) */
        .mobile-horizontal {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: hidden; /* Mencegah scroll samping jika ingin fix di layar */
        }

        .contact-info-item {
            padding: 0 5px !important;
        }

        .contact-info-icon {
            width: 45px !important;
            height: 45px !important;
            font-size: 18px !important;
            margin-bottom: 8px !important;
        }

        .info-title {
            font-size: 0.7rem !important;
            margin-bottom: 3px !important;
        }

        .info-text {
            font-size: 0.6rem !important;
            line-height: 1.2;
            word-break: break-word;
        }

        .map-container {
            height: 300px;
        }
    }
</style>

<section class="hero-kontak">
    <div class="container">
        <h1 class="display-4 text-uppercase" data-aos="fade-right">Kontak Kami</h1>
    </div>
</section>

<section class="py-5">
    <div class="container py-4">
        <h2 class="fw-bold mb-5 section-title" data-aos="fade-up">KONTAK KAMI</h2>
        
        @if(session('success'))
            <div id="alert-box" class="alert alert-success border-0 rounded-4 shadow-sm mb-4" style="transition: opacity 0.5s ease;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        
        <div class="form-container">
            @auth
                <form action="{{ route('kontak.store') }}" method="POST" data-aos="fade-up" data-aos-delay="200">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                            <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control bg-light" readonly>
                            <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <textarea name="message" class="form-control" rows="6" placeholder="Message" required></textarea>
                            <button type="submit" class="btn-kirim shadow">Kirim</button>
                        </div>
                    </div>
                </form>
            @else
                <div class="text-center p-5 border border-2 border-dashed rounded-4 bg-light" data-aos="fade-up">
                    <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-4">Silahkan login terlebih dahulu untuk mengirimkan pesan.</p>
                    <a href="{{ route('login') }}" class="btn btn-dark px-5 py-3 fw-bold text-uppercase rounded-3">Login Sekarang</a>
                </div>
            @endauth
        </div>

        <!-- Bagian yang diubah agar tetap ke samping di Mobile -->
        <div class="row text-center mt-5 py-md-5 mobile-horizontal">
            <div class="col-4 col-md-4 contact-info-item" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                <h6 class="fw-bold info-title">EMAIL</h6>
                <p class="text-muted info-text">tastyfood@gmail.com</p>
            </div>
            <div class="col-4 col-md-4 contact-info-item" data-aos="fade-up" data-aos-delay="400">
                <div class="contact-info-icon"><i class="fas fa-phone"></i></div>
                <h6 class="fw-bold info-title">PHONE</h6>
                <p class="text-muted info-text">+62 812 3456</p>
            </div>
            <div class="col-4 col-md-4 contact-info-item" data-aos="fade-up" data-aos-delay="500">
                <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <h6 class="fw-bold info-title">LOCATION</h6>
                <p class="text-muted info-text">Bandung, Indonesia</p>
            </div>
        </div>

        <div class="map-container shadow mt-4" data-aos="zoom-in" data-aos-delay="600">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.558806840512!2d107.66141237499674!3d-6.943211393056864!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7c381e3c323%3A0x5f5160f6c9796e4b!2sCYBERLABS%20-%20Jasa%20Digital%20Marketing%20%7C%20Jasa%20Pembuatan%20Website%20%7C%20Jasa%20Pembuatan%20Aplikasi!5e0!3m2!1sid!2sid!4v1776752986679!5m2!1sid!2sid" 
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true });

    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('alert-box');
        if (successAlert) {
            setTimeout(function() {
                successAlert.style.opacity = '0';
                setTimeout(function() {
                    successAlert.remove();
                }, 500);
            }, 3000);
        }
    });
</script>
@endsection