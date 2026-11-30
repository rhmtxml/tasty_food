<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $news->title }} | Tasty Food</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body { background-color: #ffffff; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; overflow-x: hidden; }
        .page-wrapper { padding: 60px 0; min-height: 100vh; }
        .btn-back-custom { display: inline-flex; align-items: center; gap: 12px; color: #000; text-decoration: none; font-weight: 800; font-size: 14px; margin-bottom: 40px; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }
        .btn-back-custom:hover { color: #ffb800; transform: translateX(-5px); }
        .img-side { flex: 0 0 55%; max-width: 55%; }
        .news-image { width: 100%; height: auto; max-height: 80vh; border-radius: 40px; object-fit: cover; box-shadow: 0 30px 60px rgba(0,0,0,0.12); }
        .text-side { flex: 0 0 45%; max-width: 45%; padding-left: 60px; }
        .badge-news { background: #ffb800; color: #000; font-weight: 800; padding: 8px 25px; border-radius: 50px; font-size: 12px; margin-bottom: 25px; display: inline-block; }
        .news-title { font-size: 3.5rem; font-weight: 900; line-height: 1.1; text-transform: uppercase; margin-bottom: 30px; letter-spacing: -1px; }
        .news-content { font-size: 1.15rem; line-height: 1.8; color: #444; text-align: justify; white-space: pre-line; }
        .divider { width: 60px; height: 6px; background: #000; margin-bottom: 30px; }

        @media (max-width: 991.98px) {
            .page-wrapper { padding: 30px 0; }
            .img-side, .text-side { flex: 0 0 100%; max-width: 100%; padding: 0 20px; }
            .text-side { margin-top: 30px; padding-left: 20px; }
            .news-title { font-size: 2.2rem; margin-bottom: 20px; }
            .news-image { border-radius: 20px; max-height: 400px; }
            .news-content { font-size: 1rem; text-align: left; }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="container-fluid px-md-5">
            <a href="{{ route('berita') }}" class="btn-back-custom" data-aos="fade-right">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>

            <div class="row align-items-start">
                <div class="img-side" data-aos="zoom-in" data-aos-duration="1000">
                    <img src="{{ asset('storage/news/' . $news->image) }}" class="news-image img-fluid" alt="News Image">
                </div>

                <div class="text-side" data-aos="fade-left" data-aos-delay="300">
                    <span class="badge-news">BERITA TERBARU</span>
                    <h1 class="news-title">{{ $news->title }}</h1>
                    <div class="divider"></div>
                    <div class="news-content">
                        {!! nl2br(e($news->content)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ once: true });</script>
</body>
</html>