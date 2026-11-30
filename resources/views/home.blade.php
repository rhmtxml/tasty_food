@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    /* --- CSS Global & Hero --- */
    .hero-wrapper { 
        min-height: 650px; 
        display: flex; 
        align-items: center; 
        position: relative; 
        overflow: hidden; 
        background: #fff; 
    }
    
    .hero-title { 
        font: 900 5.8rem/0.85 sans-serif; 
        letter-spacing: -2px; 
    }

    .hero-plate-img { 
        position: absolute; 
        top: -45px; 
        right: -100px; 
        width: 725px; 
        pointer-events: none; 
    }

    /* --- Section Konsep & Marquee Logic --- */
    .concept-bg-section {
        background: linear-gradient(rgba(255, 255, 255, 0), rgba(255, 255, 255, 0)), url('{{ asset("assets/img/Group 70.png") }}') no-repeat center;
        background-size: cover;
        padding: 120px 0 200px;
        overflow: hidden;
        position: relative;
    }

    .marquee-track {
        display: flex;
        width: max-content;
        animation: scrollRight 25s linear infinite;
    }

    .marquee-track:hover {
        animation-play-state: paused;
    }

    .marquee-item {
        width: 320px;
        padding: 0 15px;
        flex-shrink: 0;
    }

    @keyframes scrollRight {
        0% { transform: translateX(calc(-320px * 4)); }
        100% { transform: translateX(0); }
    }

    .plate-card {
        background: #fff; 
        border-radius: 25px; 
        padding: 60px 25px 40px; 
        text-align: center; 
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        transition: 0.4s ease; 
        border: 1px solid #f0f0f0; 
        height: 100%;
        margin-top: 80px;
    }

    .static-plate {
        width: 160px; 
        height: 160px; 
        object-fit: cover; 
        border-radius: 50%;
        position: absolute; 
        top: -80px; 
        left: 50%; 
        margin-left: -80px;
        border: 10px solid #fff; 
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .news-img-main { height: 420px; object-fit: cover; border-radius: 25px 25px 0 0; }
    .news-img { height: 200px; object-fit: cover; border-radius: 25px 25px 0 0; }
    .gallery-img { width: 100%; height: 280px; object-fit: cover; border-radius: 20px; transition: 0.3s ease; }

    @media (max-width: 768px) {
        .hero-wrapper { min-height: 500px; padding: 100px 0 50px; text-align: center; }
        .hero-title { font-size: 3.5rem; line-height: 1; }
        .hero-plate-img { position: relative; width: 100%; max-width: 400px; right: 0; top: 20px; display: block; margin: 0 auto; }
        .marquee-item { width: 280px; }
    }
</style>

{{-- SECTION HERO --}}
<section class="hero-wrapper">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6" style="z-index: 10;" data-aos="fade-right">
                <div style="width: 60px; height: 4px; background: #000;" class="mb-3 d-none d-md-block"></div>
                <p class="fw-bold mb-2" style="letter-spacing: 10px; font-size: 14px;">HEALTHY</p>
                <h1 class="hero-title mb-4 text-dark">TASTY FOOD</h1>
                <p class="text-muted mb-4" style="max-width: 460px; line-height: 1.8;">Nikmati kelezatan hidangan sehat yang diracik khusus untuk memanjakan lidah dan menjaga kebugaran tubuh Anda setiap hari.</p>
                <a href="{{ route('tentang') }}" class="btn btn-dark px-5 py-3 fw-bold rounded-0">TENTANG KAMI</a>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/img/img-4-2000x2000.png') }}" class="hero-plate-img" alt="Hero Plate" data-aos="fade-left" data-aos-duration="1500">
            </div>
        </div>
    </div>
</section>

{{-- SECTION TENTANG KAMI --}}
<section class="py-5 bg-white">
    <div class="container py-md-5 text-center" data-aos="fade-up">
        <h2 class="fw-bold text-uppercase mb-4 text-dark">Tentang Kami</h2>
        <p class="text-muted mx-auto mb-4 px-3" style="max-width: 800px; line-height: 1.8;">
            Tasty Food hadir sebagai solusi kuliner bagi Anda yang mengutamakan kualitas. Kami menggunakan bahan-bahan organik segar yang diproses secara profesional untuk menghasilkan rasa autentik dan kaya nutrisi.
        </p>
        <div style="width: 80px; height: 3px; background: #000;" class="mx-auto"></div>
    </div>
</section>

{{-- SECTION KONSEP (MARQUEE) --}}
<section class="concept-bg-section">
    <div class="marquee-track">
        @php 
            $concepts = [
                ['img' => 'img-1.png', 'title' => 'Bahan Organik', 'desc' => 'Dipasok langsung dari petani lokal untuk menjaga kesegaran.'],
                ['img' => 'img-2.png', 'title' => 'Resep Autentik', 'desc' => 'Perpaduan bumbu tradisional dengan teknik masak modern.'],
                ['img' => 'img-3.png', 'title' => 'Menu Sehat', 'desc' => 'Pilihan menu rendah kalori namun tetap kaya akan cita rasa.'],
                ['img' => 'img-4.png', 'title' => 'Penyajian Cepat', 'desc' => 'Menjamin hidangan tetap hangat sampai di meja pelanggan.']
            ]; 
            $marqueeData = array_merge($concepts, $concepts);
        @endphp
        
        @foreach($marqueeData as $con)
        <div class="marquee-item">
            <div class="plate-card">
                <img src="{{ asset('assets/img/' . $con['img']) }}" class="static-plate" alt="Food">
                <h5 class="fw-bold mt-4 text-uppercase">{{ $con['title'] }}</h5>
                <p class="text-muted small mb-0">{{ $con['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- SECTION BERITA --}}
<section class="py-5 bg-white">
    <div class="container py-md-5">
        <h2 class="text-center fw-bold mb-5 text-uppercase text-dark" data-aos="fade-up">Berita Kami</h2>
        <div class="row g-4">
            @if(isset($news) && $news->count() > 0)
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <img src="{{ asset('storage/news/' . $news[0]->image) }}" class="news-img-main" alt="News">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-uppercase">{{ $news[0]->title }}</h4>
                        <p class="text-muted small">{{ Str::limit($news[0]->content, 150) }}</p>
                        <a href="{{ route('berita.detail', $news[0]->id) }}" class="text-warning fw-bold text-decoration-none small text-uppercase">Baca selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    @foreach($news->skip(1)->take(4) as $item)
                    <div class="col-6" data-aos="fade-up">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <img src="{{ asset('storage/news/' . $item->image) }}" class="news-img" alt="News">
                            <div class="card-body p-2 p-md-3">
                                <h6 class="fw-bold small text-uppercase" style="font-size: 12px;">{{ Str::limit($item->title, 25) }}</h6>
                                <a href="{{ route('berita.detail', $item->id) }}" class="text-warning fw-bold text-decoration-none" style="font-size: 9px;">BACA SELENGKAPNYA</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

{{-- SECTION GALERI --}}
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold mb-5 text-uppercase text-dark" data-aos="fade-up">Galeri Kami</h2>
        <div class="row g-2 g-md-3">
            @if(isset($galleries))
                @foreach($galleries as $gallery)
                <div class="col-md-4 col-6" data-aos="zoom-in">
                    <img src="{{ asset('storage/gallery/' . $gallery->image) }}" class="gallery-img shadow-sm" alt="Gallery">
                </div>
                @endforeach
            @endif
        </div>
        <div class="mt-5">
            <a href="{{ route('galeri') }}" class="btn btn-dark px-4 px-md-5 py-3 fw-bold rounded-1">LIHAT LEBIH BANYAK</a>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ once: true, duration: 1000, easing: 'ease-out-back' });
    });
</script>
@endsection