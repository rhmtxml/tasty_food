@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    .hero-berita {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('{{ asset("assets/img/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}');
        background-size: cover; background-position: center; height: 400px;
        display: flex; align-items: center; color: white; margin-top: -100px; padding-top: 100px;
    }
    .hero-berita h1 { font-weight: 800; color: white !important; }
    .headline-img { width: 100%; border-radius: 20px; height: 400px; object-fit: cover; }
    .btn-black { background-color: #000; color: #fff; padding: 12px 30px; border-radius: 5px; font-weight: bold; text-decoration: none; font-size: 13px; }
    .news-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s; }
    .news-card:hover { transform: translateY(-10px); }
    .news-card img { border-radius: 20px 20px 0 0; height: 200px; object-fit: cover; }
    .read-more-yellow { color: #f1c40f; text-decoration: none; font-weight: bold; font-size: 13px; }
    .nav-link, .navbar-brand { color: white !important; }

    /* RESPONSIVE NEWS */
    @media (max-width: 767.98px) {
        .hero-berita { height: 300px; margin-top: -80px; padding-top: 80px; }
        .hero-berita h1 { font-size: 2.2rem; text-align: center; }
        .headline-img { height: 250px; margin-bottom: 20px; }
        .ps-md-5 { padding-left: 15px !important; text-align: center; }
        .news-card img { height: 180px; }
        h2.text-uppercase { font-size: 1.5rem; }
    }
</style>

<section class="hero-berita">
    <div class="container">
        <h1 class="display-4 text-uppercase" data-aos="fade-left">Berita Kami</h1>
    </div>
</section>

<section class="py-5">
    <div class="container py-4">
        @if($headline)
        <div class="row align-items-center" data-aos="fade-up">
            <div class="col-md-5">
                <img src="{{ asset('storage/news/' . $headline->image) }}" class="headline-img shadow img-fluid">
            </div>
            <div class="col-md-7 ps-md-5">
                <h2 class="fw-bold mb-4 text-uppercase">{{ $headline->title }}</h2>
                <p class="text-muted mb-4 text-mobile-justify">{{ Str::limit($headline->content, 600) }}</p>
                <a href="{{ route('berita.detail', $headline->id) }}" class="btn-black text-uppercase">Baca Selengkapnya</a>
            </div>
        </div>
        @endif
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-5 text-uppercase" data-aos="fade-right">Berita Lainnya</h2>
        <div class="row g-4">
            @foreach($otherNews as $index => $item)
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ ($index % 4) * 100 }}">
                <div class="card news-card h-100">
                    <img src="{{ asset('storage/news/' . $item->image) }}" class="card-img-top">
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-uppercase mb-2" style="color: #000;">{{ Str::limit($item->title, 35) }}</h6>
                        <p class="text-muted small d-none d-md-block">{{ Str::limit($item->content, 60) }}</p>
                        <a href="{{ route('berita.detail', $item->id) }}" class="read-more-yellow" style="font-size: 11px;">BACA SELENGKAPNYA</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ once: true });</script>
@endsection