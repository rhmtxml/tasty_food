<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - @yield('title')</title>
    
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            /* Gradasi Biru modern */
            background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 20px; /* Jarak aman di HP */
        }

        /* Ornamen background - otomatis leungit di HP meh enteng */
        body::before, body::after {
            content: "";
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: 0;
        }

        body::before { width: 400px; height: 400px; top: -100px; left: -100px; }
        body::after { width: 300px; height: 300px; bottom: -50px; right: -50px; }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 450px; /* Lebar maksimal di Laptop */
            padding: 40px;
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #1e40af;
            text-decoration: none;
            display: block;
            margin-bottom: 30px;
            text-align: center;
            font-size: 1.5rem;
        }

        /* Input Styling */
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.15);
            border-color: #3b82f6;
            background: #fff;
        }

        /* Button Styling */
        .btn-auth {
            background: linear-gradient(to right, #2563eb, #0ea5e9);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            color: white;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            width: 100%;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            color: white;
            filter: brightness(1.1);
        }

        /* RESPONSIVE SETTINGS */
        @media (max-width: 576px) {
            body {
                padding: 15px;
                align-items: flex-start; /* Dina HP card rada ka luhur */
                padding-top: 40px;
            }
            .auth-card {
                padding: 30px 20px; /* Padding leutikan di HP */
                border-radius: 20px;
            }
            .brand-logo {
                font-size: 1.25rem;
                margin-bottom: 20px;
            }
            /* Nyumputkeun ornamen meh katingali beresih */
            body::before, body::after {
                display: none;
            }
        }

        /* Pikeun layar leutik pisan */
        @media (max-height: 700px) {
            body { align-items: flex-start; padding-top: 20px; }
            .auth-card { padding: 25px 20px; }
        }
    </style>
</head>
<body>

    <!-- Container Utama -->
    <div class="auth-card" data-aos="zoom-in" data-aos-duration="800">
        <a href="/" class="brand-logo">
            TASTY <span style="color: #64748b;">FOOD</span>
        </a>
        
        <!-- Bagian anu bakal dieusian ku Login/Register -->
        @yield('content')
        
    </div>

    <!-- JS Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi Animasi
        AOS.init({
            once: true, // Animasi ngan sakali jalan
            duration: 800
        });
    </script>
</body>
</html>