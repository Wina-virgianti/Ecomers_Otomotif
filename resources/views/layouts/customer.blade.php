<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'InvenBar'))</title>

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
    </style>
    @stack('styles')
</head>
<body style="background: #f8fafc;">
    <!-- Navbar -->
    <nav class="navbar-customer">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="{{ route('welcome') }}">
                    <div class="logo-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="logo-text">
                        <h1>{{ config('app.name', 'InvenBar') }}</h1>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('welcome') }}" class="nav-link-customer">Beranda</a>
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

    <!-- Content -->
    @yield('content')

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Update cart count
        function updateCartCount() {
            @auth
            fetch('{{ route("cart.count") }}')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('cartCount').textContent = data.count || 0;
                });
            @endauth
        }

        updateCartCount();
    </script>
    @stack('scripts')
</body>
</html>
