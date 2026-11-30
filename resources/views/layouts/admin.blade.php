<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Tasty Food</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --sidebar-width: 260px;
        --primary-gradient: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        --accent-color: #38bdf8;
    }

    body { 
        font-family: 'Inter', sans-serif; 
        background-color: #f0f4f8; 
        overflow-x: hidden; 
    }

    /* --- Sidebar --- */
    .sidebar { 
        min-height: 100vh; 
        width: var(--sidebar-width); 
        background: var(--primary-gradient); 
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1050;
        box-shadow: 10px 0 30px rgba(37, 99, 235, 0.1);
        border-right: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .main-content { 
        margin-left: var(--sidebar-width); 
        width: calc(100% - var(--sidebar-width)); 
        transition: all 0.4s ease; 
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* --- RESPONSIVE FIX --- */
    @media (max-width: 991.98px) {
        .sidebar {
            left: calc(-1 * var(--sidebar-width)); /* Sembunyikan sidebar di kiri */
        }
        .sidebar.show {
            left: 0; /* Munculkan saat tombol diklik */
        }
        .main-content {
            margin-left: 0;
            width: 100%;
        }
        /* Overlay Style */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
            display: none;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show {
            display: block;
        }
    }

    /* --- Nav Links --- */
    .nav-link { 
        color: rgba(255, 255, 255, 0.75); 
        margin: 8px 15px; 
        border-radius: 14px; 
        padding: 12px 18px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    
    .nav-link i { 
        font-size: 1.3rem; 
        transition: transform 0.3s ease;
    }

    .nav-link:hover { 
        background: rgba(255, 255, 255, 0.15); 
        color: #fff; 
        transform: scale(1.02);
    }

    .nav-link.active { 
        background: rgba(255, 255, 255, 0.2); 
        color: #fff; 
        font-weight: 700; 
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    header {
        z-index: 1000;
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(15px);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
    }

    .btn-rounded { 
        border-radius: 50px; 
        padding: 8px 20px;
        font-weight: 600;
    }
    
    .sidebar::-webkit-scrollbar { width: 4px; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }
</style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <div class="sidebar d-flex flex-column p-3" id="adminSidebar">
            <div class="d-flex align-items-center justify-content-between px-3 mb-4 mt-2">
                <h4 class="text-white fw-bold mb-0">TASTY <span class="text-dark">ADMIN</span></h4>
                <button class="btn btn-link text-white d-lg-none p-0" id="btnSidebarClose">
                    <i class="bi bi-x-lg fs-4"></i>
                </button>
            </div>
            
            <nav class="nav flex-column flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
                </a>
                <a href="{{ route('news.index') }}" class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}">
                    <i class="bi bi-newspaper me-3"></i> Kelola Berita
                </a>
                <a href="{{ route('gallery.index') }}" class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
                    <i class="bi bi-images me-3"></i> Kelola Galeri
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots-fill me-3"></i> Pesan Kontak
                </a>
            </nav>

            <div class="border-top border-white border-opacity-25 pt-3 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn nav-link w-100 text-start text-white border-0 bg-transparent px-3">
                        <i class="bi bi-box-arrow-right me-3"></i> Logout
                    </button>
                </form>
            </div>
        </div>
   
        <div class="main-content">
            <header class="p-3 d-flex justify-content-between align-items-center border-bottom sticky-top">
                <div class="d-flex align-items-center">
                    <button class="btn btn-light border me-3 d-lg-none rounded-3" id="btnSidebarToggle">
                        <i class="bi bi-list fs-4"></i>
                    </button>
                    <nav aria-label="breadcrumb" class="d-none d-md-block">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item small text-muted">Admin</li>
                            <li class="breadcrumb-item small active fw-bold text-dark" aria-current="page">@yield('title')</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-primary btn-rounded px-3">
                        <i class="bi bi-eye me-1"></i> <span class="d-none d-sm-inline">Lihat Situs</span>
                    </a>
                    <div class="vr d-none d-sm-block"></div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-2 d-none d-sm-block">
                            <small class="d-block fw-bold text-dark" style="font-size: 0.8rem;">{{ Auth::user()->name }}</small>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role) }}</small>
                        </div>
                        <i class="bi bi-person-circle fs-4 text-secondary"></i>
                    </div>
                </div>
            </header>

            <main class="p-3 p-md-4">
                <div class="container-fluid p-0">
                    <div class="d-md-none mb-3">
                        <h4 class="fw-bold text-dark">@yield('title')</h4>
                    </div>
                    @yield('content')
                </div>
            </main>

            <footer class="mt-auto p-4 text-center text-muted border-top bg-white">
                <small>&copy; 2026 Tasty Food Admin - SMK Kelas 11 Project</small>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const btnToggle = document.getElementById('btnSidebarToggle');
            const btnClose = document.getElementById('btnSidebarClose');

            function toggleSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                // Mengatur scroll body
                if (sidebar.classList.contains('show')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = 'auto';
                }
            }
            
            btnToggle.addEventListener('click', toggleSidebar);
            btnClose.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);

            // Tutup sidebar jika layar diresize ke desktop saat sidebar terbuka
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    </script>
</body>
</html>  