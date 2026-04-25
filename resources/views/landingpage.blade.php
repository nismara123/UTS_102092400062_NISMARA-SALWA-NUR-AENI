<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengadaan Stok - Cherry Pet Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F5F7FA;
            color: #1A1A1A;
        }

        /* Navbar */
        .navbar {
            background-color: #FFFFFF !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
        }

        .navbar-brand img {
            height: 45px;
        }

        .nav-link {
            color: #424242 !important;
            font-weight: 500;
            font-size: 15px;
            padding: 0.5rem 1rem !important;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #0066B3 !important;
        }

        .btn-login {
            background-color: #E31E24;
            color: #FFFFFF !important;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #FF4444;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(227, 30, 36, 0.3);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #003D7A 0%, #0066B3 100%);
            padding: 4rem 0 5rem;
            margin-top: 76px;
            border-radius: 0 0 20px 20px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.05" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,101.3C1248,85,1344,75,1392,69.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #FFFFFF;
        }

        .hero-logo {
            background-color: #FFFFFF;
            border-radius: 50%;
            padding: 1.5rem;
            width: 120px;
            height: 120px;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .hero-logo img {
            width: 70px;
            height: 70px;
        }

        .hero-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .hero-description {
            font-size: 1rem;
            opacity: 0.95;
            font-weight: 400;
        }

        /* Features Section */
        .features-section {
            padding: 4rem 0;
            background-color: #F5F7FA;
        }

        .section-title {
            color: #0066B3;
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 3rem;
            text-align: center;
        }

        .feature-card {
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            padding: 2rem 1.5rem;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 61, 122, 0.12);
            border-color: #0066B3;
        }

        .feature-icon {
            width: 100%;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.05);
        }

        .feature-icon img {
            max-width: 100%;
            max-height: 120px;
            object-fit: contain;
        }

        .feature-title {
            color: #003D7A;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .feature-description {
            color: #757575;
            font-size: 0.9rem;
            line-height: 1.6;
            text-align: center;
        }

        /* About Section */
        .about-section {
            padding: 4rem 0;
            background-color: #FFFFFF;
        }

        .about-card {
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            padding: 3rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .about-text {
            color: #424242;
            font-size: 1rem;
            line-height: 1.9;
            text-align: justify;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #003D7A 0%, #0066B3 100%);
            color: #FFFFFF;
            padding: 3rem 0 2rem;
        }

        footer h5 {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        footer p {
            font-size: 0.95rem;
            line-height: 1.7;
            opacity: 0.95;
        }

        footer hr {
            border-color: rgba(255, 255, 255, 0.2);
            margin: 2rem 0 1.5rem;
        }

        .footer-logo {
            margin-bottom: 1.5rem;
        }

        .social-links a {
            color: #FFFFFF;
            font-size: 1.5rem;
            margin-right: 1rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .social-links a:hover {
            transform: translateY(-3px);
            opacity: 0.8;
        }

        .copyright {
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 1.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .about-card {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('asset/logo.png') }}" alt="Logo Cherry Pet Clinic">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Halaman Utama</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Sistem</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-login" href="{{ route('login') }}">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-logo">
                    <img src="{{ asset('asset/logo.png') }}" alt="Logo">
                </div>
                <h1 class="hero-title">selamat datang!</h1>
                <h2 class="hero-subtitle">Sistem Pengadaan Stok</h2>
                <p class="hero-description">Cherry Pet Clinic 24 Jam Purwokerto</p>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="features-section">
        <div class="container">
            <h2 class="section-title">Fitur Utama Sistem</h2>
            <div class="row g-4">
                @foreach($features as $feature)
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <img src="{{ asset('images/' . $feature['icon']) }}" alt="{{ $feature['title'] }}">
                        </div>
                        <h5 class="feature-title">{{ $feature['title'] }}</h5>
                        <p class="feature-description">{{ $feature['description'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="about-section">
        <div class="container">
            <h2 class="section-title">Tentang Sistem Pengadaan Stok</h2>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about-card">
                        <p class="about-text">
                            {{ $aboutContent }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="{{ asset('asset/logo.png') }}" alt="Logo" class="footer-logo" style="height: 60px;">
                    <h5>Alamat</h5>
                    <p class="mb-3">
                        Jl. MT Haryono 7, Sokaraja, Banyumas<br>
                        Kec. Sokaraja, Kabupaten Banyumas,<br>
                        Jawa Tengah 53181
                    </p>
                    <h5 class="mt-4">Kontak</h5>
                    <p class="mb-1 fw-bold">CHERRY PET CLINIC PURWOKERTO</p>
                    <p>0819 1442 3333 | +62 822 1466 5800</p>
                </div>
                <div class="col-md-6">
                    <h5>Media Sosial</h5>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            <hr>
            <p class="copyright">&copy; 2024 Cherry Pet Clinic. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
