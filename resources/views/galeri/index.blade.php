@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    .hero-galeri {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('{{ asset("assets/img/img-4-2000x2000.png") }}');
        background-size: cover; background-position: center; height: 400px;
        display: flex; align-items: center; color: white; margin-top: -100px; padding-top: 100px;
    }
    .hero-galeri h1 { font-weight: 800; letter-spacing: 2px; color: white !important; }
    .carousel-item img { height: 500px; object-fit: cover; border-radius: 15px; }
    .carousel-control-prev-icon, .carousel-control-next-icon { background-color: #fff; border-radius: 50%; padding: 20px; background-size: 50%; filter: invert(1); }
    .gallery-grid img { width: 100%; height: 250px; object-fit: cover; border-radius: 15px; transition: 0.3s; }
    .gallery-grid img:hover { transform: scale(1.03); cursor: pointer; }
    .nav-link, .navbar-brand { color: white !important; }
</style>

<section class="hero-galeri">
    <div class="container">
        <h1 class="display-4 text-uppercase" data-aos="zoom-in">Galeri Kami</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if($galleries->count() > 0)
        <div id="gallerySlider" class="carousel slide mb-5" data-bs-ride="carousel" data-aos="fade-up">
            <div class="carousel-inner">
                @foreach($galleries->take(3) as $index => $slider)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <img src="{{ asset('storage/gallery/' . $slider->image) }}" class="d-block w-100" alt="Slider">
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#gallerySlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#gallerySlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <div class="row g-4 gallery-grid">
            @foreach($galleries as $index => $gal)
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="{{ ($index % 4) * 100 }}">
                <img src="{{ asset('storage/gallery/' . $gal->image) }}" class="shadow-sm">
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5 text-muted">Belum ada foto di galeri.</div>
        @endif
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ once: true });</script>
@endsection