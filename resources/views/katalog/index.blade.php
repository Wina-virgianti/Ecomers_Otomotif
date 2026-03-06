<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Produk - {{ config('app.name', 'InvenBar') }}</title>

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

        .katalog-header {
            background: var(--primary-dark);
            color: white;
            padding: 2rem 0;
        }

        .filter-sidebar {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-btn {
            display: block;
            width: 100%;
            text-align: left;
            padding: 0.75rem 1rem;
            border: none;
            background: transparent;
            color: #475569;
            border-radius: 8px;
            margin-bottom: 0.25rem;
            transition: all 0.2s;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--accent-orange);
            color: white;
        }

        .search-box {
            background: white;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 1rem;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .product-body {
            padding: 1.25rem;
        }

        .product-category {
            color: var(--accent-orange);
            font-size: 0.85rem;
            font-weight: 600;
        }

        .product-title {
            font-weight: 600;
            color: #1e293b;
            margin: 0.5rem 0;
        }

        .product-rating {
            color: #fbbf24;
            font-size: 0.9rem;
        }

        .product-price {
            color: var(--accent-orange);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .product-stock {
            color: #64748b;
            font-size: 0.85rem;
        }

        .btn-cart {
            width: 45px;
            height: 45px;
            background: var(--accent-orange);
            color: white;
            border: none;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cart:hover {
            background: #ea580c;
        }

        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #ef4444;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .product-card-wrapper {
            position: relative;
        }

        /* Modal Styles */
        .modal-product .modal-content {
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-product .modal-header {
            border-bottom: none;
            padding: 1.5rem 1.5rem 0;
        }

        .modal-product .modal-body {
            padding: 1.5rem;
        }

        .modal-product-image {
            border-radius: 12px;
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .modal-product-price {
            color: var(--accent-orange);
            font-size: 1.75rem;
            font-weight: 700;
        }

        .btn-add-cart {
            background: var(--accent-orange);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-add-cart:hover {
            background: #ea580c;
            color: white;
        }

        .btn-buy-now {
            border: 1px solid var(--accent-orange);
            color: var(--accent-orange);
            background: transparent;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-buy-now:hover {
            background: rgba(249, 115, 22, 0.1);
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
                    <a href="{{ route('katalog.index') }}" class="btn btn-nav-orange">Katalog Produk</a>

                    @auth
                        <a href="{{ route('cart.index') }}" class="nav-link-customer cart-icon-wrapper">
                            <i class="bi bi-cart3" style="font-size: 1.25rem;"></i>
                            <span class="cart-badge" id="cartCount">0</span>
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
                    @else
                        <a href="{{ route('login') }}" class="btn btn-nav-outline">
                            <i class="bi bi-person me-1"></i> Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="katalog-header">
        <div class="container">
            <h1 class="fw-bold mb-2">Katalog Produk</h1>
            <p class="mb-0 opacity-75">Temukan Pilihan Terbaik untuk Kebutuhan Otomotif Anda!</p>
        </div>
    </div>

    <!-- Content -->
    <div class="container py-4">
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3 mb-4">
                <div class="filter-sidebar">
                    <h6 class="fw-bold mb-3">Filter Kategori</h6>
                    <a href="{{ route('katalog.index') }}" class="filter-btn {{ !request('kategori') ? 'active' : '' }}">
                        Semua
                    </a>
                    @foreach($kategoris as $kategori)
                        <a href="{{ route('katalog.index', ['kategori' => $kategori->id]) }}"
                           class="filter-btn {{ request('kategori') == $kategori->id ? 'active' : '' }}">
                            {{ $kategori->nama_kategori }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9">
                <!-- Search -->
                <form action="{{ route('katalog.index') }}" method="GET" class="mb-4">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="search-box">
                        <i class="bi bi-search text-muted"></i>
                        <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
                    </div>
                </form>

                <!-- Product Grid -->
                <div class="row g-4">
                    @forelse($barangs as $barang)
                        <div class="col-md-4">
                            <div class="product-card-wrapper">
                                @if($barang->jumlah < 10)
                                    <span class="stock-badge">Stok Terbatas</span>
                                @endif
                                <div class="product-card" style="cursor: pointer;" onclick="showProductDetail({{ $barang->id }})">
                                    @if($barang->gambar)
                                        <img src="{{ asset('gambar-barang/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}" class="product-image">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1560343090-f0409e92791a?w=400" alt="{{ $barang->nama_barang }}" class="product-image">
                                    @endif
                                    <div class="product-body">
                                        <span class="product-category">{{ $barang->kategori->nama_kategori ?? 'Uncategorized' }}</span>
                                        <h6 class="product-title">{{ $barang->nama_barang }}</h6>
                                        <div class="product-rating mb-2">
                                            <i class="bi bi-star-fill"></i> 4.{{ rand(5,9) }} <span class="text-muted">({{ rand(50, 200) }})</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-end">
                                            <div>
                                                <div class="product-price">Rp {{ number_format($barang->harga ?? 0, 0, ',', '.') }}</div>
                                                <div class="product-stock">Stok: {{ $barang->jumlah }}</div>
                                            </div>
                                            <button class="btn-cart" onclick="event.stopPropagation(); addToCart({{ $barang->id }})">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="bi bi-box-seam" style="font-size: 4rem; color: #cbd5e1;"></i>
                                <h5 class="mt-3 text-muted">Tidak ada produk ditemukan</h5>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div class="modal fade modal-product" id="productModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Detail Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5">
                            <img id="modalProductImage" src="" alt="" class="modal-product-image">
                        </div>
                        <div class="col-md-7">
                            <h4 id="modalProductName" class="fw-bold"></h4>
                            <div class="product-rating mb-2">
                                <i class="bi bi-star-fill"></i> <span id="modalRating">4.7</span> <span class="text-muted">(<span id="modalReviews">89</span> ulasan)</span>
                            </div>
                            <div class="modal-product-price mb-2" id="modalProductPrice"></div>
                            <p class="text-muted mb-3">Stok tersedia: <strong id="modalProductStock"></strong> unit</p>

                            <h6 class="fw-bold">Deskripsi</h6>
                            <p class="text-muted" id="modalProductDesc">Produk berkualitas tinggi dengan garansi resmi untuk kenyamanan penggunaan Anda.</p>

                            <h6 class="fw-bold">Spesifikasi</h6>
                            <ul class="text-muted" id="modalProductSpecs">
                                <li>Kategori: <span id="modalProductKategori"></span></li>
                                <li>Lokasi: <span id="modalProductLokasi"></span></li>
                            </ul>

                            <div class="d-flex gap-3 mt-4">
                                <button class="btn-add-cart" onclick="addToCartFromModal()">
                                    <i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang
                                </button>
                                <button class="btn-buy-now" onclick="buyNow()">
                                    Beli Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        let currentProductId = null;
        let currentProductPrice = 0;

        function showProductDetail(id) {
            currentProductId = id;
            fetch(`/katalog/${id}`)
                .then(res => res.json())
                .then(data => {
                    currentProductPrice = data.harga || 0;

                    document.getElementById('modalProductName').textContent = data.nama_barang;
                    document.getElementById('modalProductPrice').textContent = 'Rp ' + currentProductPrice.toLocaleString('id-ID');
                    document.getElementById('modalProductStock').textContent = data.jumlah;
                    document.getElementById('modalProductKategori').textContent = data.kategori?.nama_kategori || '-';
                    document.getElementById('modalProductLokasi').textContent = data.lokasi?.nama_lokasi || '-';
                    document.getElementById('modalRating').textContent = (4 + Math.random()).toFixed(1);
                    document.getElementById('modalReviews').textContent = Math.floor(Math.random() * 150 + 50);

                    const imageUrl = data.gambar
                        ? `/gambar-barang/${data.gambar}`
                        : 'https://images.unsplash.com/photo-1560343090-f0409e92791a?w=400';
                    document.getElementById('modalProductImage').src = imageUrl;

                    new bootstrap.Modal(document.getElementById('productModal')).show();
                });
        }

        function addToCart(id) {
            @auth
                fetch('/cart', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ barang_id: id })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cartCount').textContent = data.cart_count;
                        alert('Berhasil ditambahkan ke keranjang!');
                    }
                });
            @else
                window.location.href = '{{ route("login") }}';
            @endauth
        }

        function addToCartFromModal() {
            if (currentProductId) {
                addToCart(currentProductId);
            }
        }

        function buyNow() {
            @auth
                if (currentProductId) {
                    addToCart(currentProductId);
                    setTimeout(() => {
                        window.location.href = '{{ route("cart.index") }}';
                    }, 500);
                }
            @else
                window.location.href = '{{ route("login") }}';
            @endauth
        }

        // Load cart count
        @auth
        fetch('{{ route("cart.count") }}')
            .then(res => res.json())
            .then(data => {
                document.getElementById('cartCount').textContent = data.count;
            });
        @endauth
    </script>
</body>
</html>
