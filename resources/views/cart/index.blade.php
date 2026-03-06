<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - {{ config('app.name', 'InvenBar') }}</title>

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

        .btn-nav-orange {
            background: var(--accent-orange);
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
        }

        .btn-nav-outline {
            border: 1px solid var(--accent-orange);
            color: var(--accent-orange);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            background: transparent;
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

        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-category {
            color: var(--accent-orange);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .cart-item-title {
            font-weight: 600;
            color: #1e293b;
            margin: 0.25rem 0;
        }

        .cart-item-price {
            color: var(--accent-orange);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .quantity-btn:hover {
            background: #f8fafc;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            border: none;
            font-weight: 600;
        }

        /* Remove arrows from number input */
        .quantity-input::-webkit-outer-spin-button,
        .quantity-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .quantity-input[type=number] {
            -moz-appearance: textfield;
        }

        .btn-delete {
            color: #ef4444;
            background: none;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
        }

        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 2rem;
        }

        .summary-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1e293b;
            margin-bottom: 1.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            color: #64748b;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
            margin-top: 1rem;
        }

        .summary-total-label {
            font-weight: 600;
            color: #1e293b;
        }

        .summary-total-value {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--accent-orange);
        }

        .btn-checkout {
            width: 100%;
            background: var(--accent-orange);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-checkout:hover {
            background: #ea580c;
            color: white;
        }

        .btn-continue {
            width: 100%;
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            padding: 1rem;
            border-radius: 8px;
            font-weight: 500;
            margin-top: 0.75rem;
        }

        .btn-continue:hover {
            background: #f8fafc;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-cart-icon {
            font-size: 5rem;
            color: #cbd5e1;
        }
    </style>
</head>
<body style="background: #f8fafc;">
    <!-- Navbar -->
    <nav class="navbar-customer">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a class="navbar-brand" href="/">
                    <div class="logo-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="logo-text">
                        <h1>{{ config('app.name', 'InvenBar') }}</h1>
                        <p>Your Trusted Partner</p>
                    </div>
                </a>

                <div class="d-flex align-items-center gap-3">
                    <a href="/" class="nav-link-customer">Beranda</a>
                    <a href="{{ route('katalog.index') }}" class="nav-link-customer">Katalog Produk</a>

                    <a href="{{ route('cart.index') }}" class="nav-link-customer cart-icon-wrapper">
                        <i class="bi bi-cart3" style="font-size: 1.25rem;"></i>
                        <span class="cart-badge">{{ $carts->sum('quantity') }}</span>
                    </a>

                    @if(auth()->user()->hasRole(['admin', 'petugas']))
                        <a href="{{ route('dashboard') }}" class="btn btn-nav-outline">Admin</a>
                    @else
                        <div class="dropdown">
                            <a href="#" class="btn btn-nav-outline dropdown-toggle" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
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
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container py-4">
        <h1 class="fw-bold mb-4">Keranjang Belanja</h1>

        @if($carts->count() > 0)
            <div class="row">
                <div class="col-lg-8">
                    @foreach($carts as $cart)
                        <div class="cart-item">
                            <div class="d-flex gap-3">
                                @if($cart->barang->gambar)
                                    <img src="{{ asset('gambar-barang/' . $cart->barang->gambar) }}" alt="" class="cart-item-image">
                                @else
                                    <div class="cart-item-image d-flex align-items-center justify-content-center" style="background: #f1f5f9;">
                                        <i class="bi bi-box text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                @endif

                                <div class="flex-grow-1">
                                    <span class="cart-item-category">{{ $cart->barang->kategori->nama_kategori ?? 'Uncategorized' }}</span>
                                    <h6 class="cart-item-title">{{ $cart->barang->nama_barang }}</h6>

                                    <div class="d-flex align-items-center gap-3 mt-2">
                                        <div class="quantity-control">
                                            <button class="quantity-btn" onclick="updateQuantity({{ $cart->id }}, -1)">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" class="quantity-input" value="{{ $cart->quantity }}" min="1" data-cart-id="{{ $cart->id }}" onchange="updateQuantityDirect(this)">
                                            <button class="quantity-btn" onclick="updateQuantity({{ $cart->id }}, 1)">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <form action="{{ route('cart.destroy', $cart) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="bi bi-trash" style="font-size: 1.25rem;"></i>
                                        </button>
                                    </form>
                                    <div class="cart-item-price">Rp {{ number_format($cart->barang->harga * $cart->quantity, 0, ',', '.') }}</div>
                                    <small class="text-muted">Rp {{ number_format($cart->barang->harga, 0, ',', '.') }} / unit</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-4">
                    <div class="summary-card">
                        <h5 class="summary-title">Ringkasan Pesanan</h5>

                        <div class="summary-row">
                            <span>Subtotal ({{ $carts->sum('quantity') }} item)</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Biaya Admin</span>
                            <span class="text-success">Gratis</span>
                        </div>

                        <div class="summary-total">
                            <span class="summary-total-label">Total</span>
                            <span class="summary-total-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn-checkout">
                            Lanjut ke Pembayaran <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('katalog.index') }}" class="btn btn-continue">
                            Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <i class="bi bi-cart-x empty-cart-icon"></i>
                <h4 class="mt-3">Keranjang Anda Kosong</h4>
                <p class="text-muted">Mulai belanja dan temukan produk terbaik untuk Anda</p>
                <a href="{{ route('katalog.index') }}" class="btn btn-nav-orange mt-3">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function updateQuantity(cartId, change) {
            const input = event.target.closest('.quantity-control').querySelector('.quantity-input');
            let newQty = parseInt(input.value) + change;

            if (newQty < 1) newQty = 1;

            fetch(`/cart/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: newQty })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }

        function updateQuantityDirect(input) {
            const cartId = input.dataset.cartId;
            let newQty = parseInt(input.value);

            if (isNaN(newQty) || newQty < 1) {
                newQty = 1;
                input.value = 1;
            }

            fetch(`/cart/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ quantity: newQty })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        }
    </script>
</body>
</html>
