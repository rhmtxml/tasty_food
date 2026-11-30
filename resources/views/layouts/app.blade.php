<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - Healthy & Tasty</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        
        .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 65px;
        background: #fff;
        display: flex;
        justify-content: space-around;
        align-items: center;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        z-index: 9999;
    }

    .mobile-nav-item {
        text-decoration: none;
        color: #888;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex: 1;
        height: 100%;
        position: relative; /* Penting untuk posisi garis */
        transition: 0.3s;
    }

    .mobile-nav-item i {
        font-size: 18px;
        margin-bottom: 4px;
    }

    .mobile-nav-item span {
        font-size: 10px;
        font-weight: 700;
    }

    /* Styling saat item ACTIVE */
    .mobile-nav-item.active {
        color: #000; /* Warna icon & teks saat aktif */
    }

    /* Efek Garis Bawah */
    .mobile-nav-item.active::after {
        content: "";
        position: absolute;
        bottom: 0; /* Menempel di paling bawah */
        left: 20%; /* Lebar garis tidak full agar manis */
        right: 20%;
        height: 4px; /* Ketebalan garis */
        background-color: #000000; /* Ganti warna sesuai tema Tasty Food kamu */
        border-radius: 10px 10px 0 0; /* Garis agak membulat di atas */
    }
        body { 
            font-family: 'Poppins', sans-serif; 
            overflow-x: hidden; 
            background-color: #f8f9fa;
        }

        /* --- NAVBAR DESKTOP --- */
        .navbar-brand { letter-spacing: 2px; color: #000 !important; margin-right: 3rem; }
        .nav-link { font-size: 13px; letter-spacing: 1px; color: #000 !important; transition: 0.3s; }
        /* .nav-link:hover { color: #000000 !important; } */
        .btn-login { border-radius: 8px; border: none; background-color: #000 !important; color: #fff !important; font-size: 13px; }

        /* --- BOTTOM NAVIGATION (MOBILE ONLY) --- */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: #fff;
            display: flex;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            z-index: 1050;
            border-radius: 20px 20px 0 0;
            padding-bottom: env(safe-area-inset-bottom);
        }

        .mobile-nav-item {
            text-decoration: none;
            color: #888;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-size: 10px;
            font-weight: 600;
            transition: 0.3s;
            flex: 1;
        }

        .mobile-nav-item i {
            font-size: 20px;
            margin-bottom: 4px;
        }

        /* Class Active untuk warna biru */


        /* --- FOOTER STYLING --- */
        .footer { background: #111; color: white; padding: 80px 0 20px; }
        .footer h5, .footer h6 { margin-bottom: 25px; }
        .footer-link { color: #888; text-decoration: none; display: block; margin-bottom: 10px; font-size: 14px; transition: 0.3s; }
        .footer-link:hover { color: #fff; padding-left: 5px; }
        .social-icon { 
            width: 35px; height: 35px; background: #333; 
            display: inline-flex; align-items: center; justify-content: center; 
            border-radius: 50%; color: white; margin-right: 10px; transition: 0.3s;
        }
        .social-icon:hover { background: #4e4e4e; }

        @media (max-width: 991.98px) {
            body { padding-bottom: 80px; } 
            .navbar-desktop { display: none !important; } 
        }
        .profile-circle {
        width: 35px;
        height: 35px;
        background-color: #f0f0f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #000;
        color: #000;
        transition: 0.3s;
    }

    .profile-circle:active {
        background-color: #000;
        color: #fff;
    }

    /* Menghilangkan panah dropdown pada profil bulat */
    #mobileProfileDropdown::after {
        display: none !important;
    }

    .dropdown-menu {
        font-size: 14px;
        border-radius: 15px !important;
    }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg py-4 navbar-desktop d-none d-lg-block">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">TASTY FOOD</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav text-uppercase fw-bold">
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="/berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="/galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="/kontak">Kontak</a></li>
                </ul>
                <ul class="navbar-nav ms-auto text-uppercase fw-bold">
                    @guest
                        <li class="nav-item"><a class="btn btn-login px-4 py-2" href="{{ route('login') }}">LOGIN</a></li>
                    @endguest
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fa fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                @if(Auth::user()->role == 'admin')
                                    <li><a class="dropdown-item" href="/admin/dashboard"><i class="fa fa-gauge-high me-2"></i> Dashboard Admin</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fa fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="mobile-bottom-nav d-lg-none">
    <a href="/" class="mobile-nav-item {{ request()->is('/') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>HOME</span>
    </a>
    <a href="/tentang" class="mobile-nav-item {{ request()->is('tentang*') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-info"></i>
        <span>TENTANG</span>
    </a>
    <a href="/berita" class="mobile-nav-item {{ request()->is('berita*') ? 'active' : '' }}">
        <i class="fa-solid fa-newspaper"></i>
        <span>BERITA</span>
    </a>
    <a href="/galeri" class="mobile-nav-item {{ request()->is('galeri*') ? 'active' : '' }}">
        <i class="fa-solid fa-images"></i>
        <span>GALERI</span>
    </a>
    <a href="/kontak" class="mobile-nav-item {{ request()->is('kontak*') ? 'active' : '' }}">
        <i class="fa-solid fa-phone"></i>
        <span>KONTAK</span>
    </a>
</div>

    <main>
    <!-- Header Mobile Baru -->
    <div class="d-lg-none bg-white p-3 border-bottom sticky-top">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- Brand tetap di kiri/tengah sesuai keinginan -->
            <span class="fw-bold" style="letter-spacing: 2px;">TASTY FOOD</span>

            <!-- Profile / Login Section -->
            <div class="dropdown">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-sm btn-dark rounded-pill px-3" style="font-size: 11px;">
                        LOGIN
                    </a>
                @endguest

                @auth
                    <a href="#" class="text-dark" id="mobileProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="profile-circle">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="mobileProfileDropdown">
                        <li class="px-3 py-2 border-bottom">
                            <small class="text-muted d-block"></small>
                            <span class="fw-bold">{{ Auth::user()->name }}</span>
                        </li>
                        @if(Auth::user()->role == 'admin')
                            <li><a class="dropdown-item py-2" href="/admin/dashboard"><i class="fa fa-gauge-high me-2 text-primary"></i> Dashboard Admin</a></li>
                            <li><hr class="dropdown-divider"></li>
                        @endif
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="fa fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                @endauth
            </div>
        </div>
    </div>

    @yield('content')
</main>

    <footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-12">
                <h5 class="fw-bold text-uppercase mb-4">Tasty Food</h5>
                <p class="text-secondary pe-lg-5" style="line-height: 1.8; font-size: 14px;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
                <div class="mt-4">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold mb-4">Useful links</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Blog</a></li>
                    <li><a href="#" class="footer-link">Hewan</a></li>
                    <li><a href="/galeri" class="footer-link">Galeri</a></li>
                    <li><a href="#" class="footer-link">Testimonial</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold mb-4">Privacy</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Karir</a></li>
                    <li><a href="/tentang" class="footer-link">Tentang Kami</a></li>
                    <li><a href="/kontak" class="footer-link">Kontak Kami</a></li>
                    <li><a href="#" class="footer-link">Servis</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-4">
                <h6 class="fw-bold mb-4">Contact Info</h6>
                <p class="text-secondary mb-3" style="font-size: 14px;">
                    <i class="fa-regular fa-envelope me-3 text-white"></i> tastyfood@gmail.com
                </p>
                <p class="text-secondary mb-3" style="font-size: 14px;">
                    <i class="fa-solid fa-phone me-3 text-white"></i> +62 812 3456 7890
                </p>
                <p class="text-secondary" style="font-size: 14px;">
                    <i class="fa-solid fa-location-dot me-3 text-white"></i> Kota Bandung, Jawa Barat
                </p>
            </div>
        </div>

        <div class="text-center mt-5 pt-4">
            <small class="text-secondary" style="font-size: 12px; opacity: 0.6;">
                Copyright ©2023 All rights reserved
            </small>
        </div>
    </div>
</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const navItems = document.querySelectorAll('.mobile-nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function() {
                navItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>