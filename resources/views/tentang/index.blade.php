@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    .navbar { background-color: transparent !important; box-shadow: none !important; }
    .nav-link, .navbar-brand { color: #ffffff !important; }

    .hero-about {
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                    url('{{ asset("assets/img/monika-grabkowska-P1aohbiT-EY-unsplash.jpg") }}');
        background-size: cover; 
        background-position: center; 
        height: 500px;
        display: flex; 
        align-items: center; 
        color: white; 
        margin-top: -100px; 
        padding-top: 100px;
    }

    .hero-about h1 { color: #ffffff !important; font-weight: 800; }
    .section-title { color: #000000 !important; font-weight: 800; margin-bottom: 20px; }

    .about-img-frame { 
        width: 100%; 
        height: 350px; 
        object-fit: cover; 
        border-radius: 20px; 
        transition: 0.3s; 
    }

    .about-img-frame:hover { transform: scale(1.02); }
    .text-justify { text-align: justify; }

    @media (max-width: 767.98px) {
        .hero-about { height: 350px; margin-top: -80px; padding-top: 80px; }
        .hero-about h1 { font-size: 2.5rem; text-align: center; width: 100%; }
        .section-title { font-size: 1.8rem; text-align: center; }
        .about-img-frame { height: 250px; margin-bottom: 20px; }
    }
</style>

<section class="hero-about mb-5">
    <div class="container">
        <h1 class="display-3 text-uppercase" data-aos="fade-down">Tentang Kami</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Section: Tasty Food -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6" data-aos="fade-right">
                <h2 class="section-title">TASTY FOOD</h2>
                <p class="fw-bold">Menyajikan Kebahagiaan Melalui Hidangan Penuh Nutrisi.</p>
                <p class="text-muted text-justify">
                    Tasty Food bermula dari keinginan untuk menghadirkan makanan yang tidak hanya lezat di lidah, tetapi juga baik bagi tubuh. Kami percaya bahwa bahan makanan adalah investasi terbaik untuk kesehatan jangka panjang.
                </p>
                <p class="text-muted text-justify">
                    Dengan koki berpengalaman dan standar kebersihan yang ketat, kami mengolah setiap pesanan sebagai karya seni yang siap memberikan energi positif bagi hari-hari Anda.
                </p>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset('assets/img/brooke-lark-oaz0raysASk-unsplash.jpg') }}" class="about-img-frame shadow">
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="400">
                <img src="{{ asset('assets/img/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" class="about-img-frame shadow">
            </div>
        </div>

        <!-- Section: Visi -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6 ps-md-5 order-1 order-md-2" data-aos="fade-left">
                <h2 class="section-title">VISI</h2>
                <p class="text-muted text-justify">
                    Menjadi pelopor gaya hidup sehat melalui hidangan berkualitas tinggi yang dapat dinikmati oleh semua kalangan, serta menginspirasi masyarakat untuk lebih menghargai setiap nutrisi yang dikonsumsi demi masa depan yang lebih bugar.
                </p>
            </div>
            <div class="col-6 col-md-3 order-2 order-md-1" data-aos="fade-up">
                <img src="{{ asset('assets/img/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" class="about-img-frame shadow">
            </div>
            <div class="col-6 col-md-3 order-3 order-md-1" data-aos="fade-up" data-aos-delay="200">
                <img src="{{ asset('assets/img/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" class="about-img-frame shadow">
            </div>
        </div>

        <!-- Section: Misi -->
        <div class="row align-items-center">
            <div class="col-md-6" data-aos="fade-right">
                <h2 class="section-title">MISI</h2>
                <ul class="text-muted" style="line-height: 2;">
                    <li>Menyediakan makanan lezat dengan standar kesegaran bahan organik terbaik.</li>
                    <li>Berinovasi menciptakan menu kreatif yang menyeimbangkan rasa dan kesehatan.</li>
                    <li>Membangun ekosistem yang mendukung petani lokal melalui rantai pasok berkelanjutan.</li>
                    <li>Memberikan pelayanan terbaik yang hangat dan personal kepada setiap pelanggan.</li>
                </ul>
            </div>
            <div class="col-md-6" data-aos="flip-left">
                <img src="{{ asset('assets/img/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" class="about-img-frame w-100 shadow" style="height: 300px;">
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ once: true });</script>
@endsection