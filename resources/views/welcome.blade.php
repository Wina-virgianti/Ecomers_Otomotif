<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'STARION PT WOOIN') }}</title>

    <link rel="stylesheet" href="{{ asset('bootstrap/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary-dark: #1e293b;
            --accent-orange: #f97316;
        }

        .navbar-customer {
            background: var(--primary-dark);
            padding: 1rem 0;
        }

        .navbar-customer .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--accent-orange);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .logo-text h1 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
        }

        .logo-text p {
            margin: 0;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.7);
        }

        .nav-link-customer {
            color: white !important;
            padding: 0.5rem 1rem !important;
            font-weight: 500;
        }

        .nav-link-customer:hover {
            color: var(--accent-orange) !important;
        }

        .btn-nav-orange {
            background: var(--accent-orange);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
        }

        .btn-nav-orange:hover {
            background: #ea580c;
            color: white;
        }

        .btn-nav-outline {
            border: 1px solid var(--accent-orange);
            color: var(--accent-orange);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            background: transparent;
        }

        .btn-nav-outline:hover {
            background: var(--accent-orange);
            color: white;
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(15, 23, 42, 0.9)),
                        url("/images/bg-wooin.jpg");
            background-size: cover;
            background-position: center;
            min-height: 85vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero-content p {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .hero-stats {
            display: flex;
            gap: 4rem;
            margin-top: 4rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .stat-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .stat-item p {
            margin: 0;
            opacity: 0.7;
        }

        .orange-bar {
            height: 80px;
            background: var(--accent-orange);
        }

        .cart-icon-wrapper {
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-fitur {
            padding: 5rem 0;
            background: #f8fafc;
        }

        .section-fitur h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
        }

        .fitur-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .fitur-card:hover {
            transform: translateY(-5px);
        }

        .fitur-icon {
            width: 70px;
            height: 70px;
            background: rgba(249, 115, 22, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--accent-orange);
        }

        .footer-customer {
            background: var(--primary-dark);
            color: white;
            padding: 2rem 0;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-customer">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="/">
                    <div class="logo-icon p-0" style="background: none; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <img src="/images/wnn.png" alt="Logo Starion" style="width: 36px; height: 36px; object-fit: contain; border-radius: 8px; display: block;" />
                    </div>
                    <div class="logo-text">
                        <h1 style="margin:0; font-size:1.25rem; font-weight:700; color:white;">{{ config('app.name', 'InvenBar') }}</h1>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <a href="/" class="btn btn-nav-orange">Beranda</a>
                    <a href="{{ route('katalog.index') }}" class="nav-link-customer">Katalog Produk</a>

                    @auth
                        <a href="{{ route('cart.index') }}" class="nav-link-customer cart-icon-wrapper">
                            <i class="bi bi-cart3" style="font-size: 1.25rem;"></i>
                            <span class="cart-badge" id="cartCount">0</span>
                        </a>

                        @if(auth()->user()->hasRole(['admin', 'petugas']))
                            <a href="{{ route('dashboard') }}" class="btn btn-nav-outline">
                                <i class="bi bi-person me-1"></i> Admin
                            </a>
                        @else
                            <div class="dropdown">
                                <a href="#" class="btn btn-nav-outline dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-person me-1"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('pesanan.index') }}">
                                            <i class="bi bi-bag me-2"></i>Pesanan Saya
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-nav-outline">
                            <i class="bi bi-person me-1"></i> Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
         

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1>Solusi Terpercaya untuk Kebutuhan Manufaktur & Industri Anda</h1>
                        <p>PT Starion Wooin adalah perusahaan manufaktur yang berfokus pada produksi komponen berkualitas tinggi untuk kebutuhan industri. Dengan dukungan teknologi modern dan tenaga kerja berpengalaman, kami berkomitmen memberikan produk yang presisi, andal, dan sesuai standar internasional. Dipercaya oleh berbagai perusahaan nasional maupun internasional, PT Starion Wooin terus berinovasi untuk mendukung efisiensi, kualitas, dan kepuasan pelanggan sejak berdiri.</p>

                        <div class="d-flex gap-3">
                            <a href="{{ route('katalog.index') }}" class="btn btn-nav-orange px-4 py-2">
                                Lihat Katalog
                            </a>
                            <a href="#fitur" class="btn btn-nav-outline px-4 py-2">
                                Tentang Kami
                            </a>
                        </div>
                    </div>

                    <div class="hero-stats">
                        <div class="stat-item">
                            <h3>15+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="stat-item">
                            <h3>10K+</h3>
                            <p>Pengguna Aktif</p>
                        </div>
                        <div class="stat-item">
                            <h3>1000+</h3>
                            <p>Perusahaan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Orange Bar -->
    <div class="orange-bar"></div>

    <!-- Fitur Section -->
    <section id="fitur" class="section-fitur">
        <div class="container">
            <h2 class="text-center">Fitur Unggulan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="fitur-card">
                        <div class="fitur-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h5 class="fw-bold">Manajemen Barang</h5>
                        <p class="text-muted">Tambah, edit, dan hapus barang dengan mudah sesuai kebutuhan instansi Anda.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fitur-card">
                        <div class="fitur-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h5 class="fw-bold">Laporan Cepat</h5>
                        <p class="text-muted">Dapatkan laporan stok barang secara real-time untuk pengambilan keputusan yang lebih baik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="fitur-card">
                        <div class="fitur-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5 class="fw-bold">Akses Multi-User</h5>
                        <p class="text-muted">Bekerja sama dengan tim Anda, dengan kontrol hak akses yang terjaga.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-customer">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('app.name') }} - Semua Hak Dilindungi</p>
        </div>
    </footer>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @auth
    <script>
        fetch('{{ route("cart.count") }}')
            .then(res => res.json())
            .then(data => {
                document.getElementById('cartCount').textContent = data.count;
            });
    </script>
    @endauth
</body>
</html>
