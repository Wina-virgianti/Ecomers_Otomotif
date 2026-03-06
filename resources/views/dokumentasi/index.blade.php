<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Project Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
        }
        .header-section {
            background-color: #1e293b;
            padding: 50px 0;
            margin-bottom: 40px;
        }
        .card-doc {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.2s ease;
            background: white;
        }
        .card-doc:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: #3b82f6;
        }
        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
        .icon-wrapper i {
            font-size: 1.75rem;
        }
        .bg-migration { background-color: #fef3c7; color: #d97706; }
        .bg-model { background-color: #dbeafe; color: #2563eb; }
        .bg-controller { background-color: #dcfce7; color: #16a34a; }
        .bg-views { background-color: #f3e8ff; color: #9333ea; }
        .bg-views-detail { background-color: #fce7f3; color: #db2777; }
        .btn-doc {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
        }
        .check-item {
            color: #64748b;
            font-size: 0.875rem;
        }
        .check-item i {
            color: #22c55e;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-section text-white">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-3">
                <i class="bi bi-book me-3"></i>Dokumentasi Project
            </h1>
            <p class="lead opacity-75 mb-0">Dokumentasi lengkap tentang struktur dan penjelasan project Laravel</p>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Cards -->
        <div class="row g-4">
            <!-- Migration Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-doc h-100 p-4">
                    <div class="card-body">
                        <div class="icon-wrapper bg-migration">
                            <i class="bi bi-database"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Migrations</h5>
                        <p class="text-muted small mb-3">Struktur database, tabel, kolom, dan relasi foreign key.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Users</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Kategoris</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Lokasis</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Barangs</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Carts</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Table Pembayarans</li>
                        </ul>
                        <a href="{{ route('dokumentasi.migrations') }}" class="btn btn-warning btn-doc w-100">
                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Models Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-doc h-100 p-4">
                    <div class="card-body">
                        <div class="icon-wrapper bg-model">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Models</h5>
                        <p class="text-muted small mb-3">Eloquent Models, properti fillable, dan relasi antar model.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model User</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model Kategori</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model Lokasi</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model Barang</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model Cart</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Model Pembayaran</li>
                        </ul>
                        <a href="{{ route('dokumentasi.models') }}" class="btn btn-primary btn-doc w-100">
                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Controllers Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-doc h-100 p-4">
                    <div class="card-body">
                        <div class="icon-wrapper bg-controller">
                            <i class="bi bi-gear"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Controllers</h5>
                        <p class="text-muted small mb-3">Controllers, method CRUD, validasi, dan business logic.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>KategoriController</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>LokasiController</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>BarangController</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>CartController</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>CheckoutController</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>PembayaranController</li>
                        </ul>
                        <a href="{{ route('dokumentasi.controllers') }}" class="btn btn-success btn-doc w-100">
                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Views Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-doc h-100 p-4">
                    <div class="card-body">
                        <div class="icon-wrapper bg-views">
                            <i class="bi bi-window"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Views</h5>
                        <p class="text-muted small mb-3">Blade Template, pengambilan data, looping, dan styling.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Blade Template</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Layout & Extends</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Pengambilan Data</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Looping Data</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Blade Component</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Styling CSS</li>
                        </ul>
                        <a href="{{ route('dokumentasi.views') }}" class="btn btn-doc w-100" style="background-color: #9333ea; color: white;">
                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Views Per Halaman Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card card-doc h-100 p-4">
                    <div class="card-body">
                        <div class="icon-wrapper bg-views-detail">
                            <i class="bi bi-file-earmark-code"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Views Per Halaman</h5>
                        <p class="text-muted small mb-3">Penjelasan spesifik setiap halaman view dan data yang digunakan.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Dashboard</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Daftar Barang</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Form Create/Edit</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Katalog</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Keranjang</li>
                            <li class="check-item"><i class="bi bi-check-circle me-2"></i>Checkout & Pesanan</li>
                        </ul>
                        <a href="{{ route('dokumentasi.views-detail') }}" class="btn btn-doc w-100" style="background-color: #db2777; color: white;">
                            Lihat Detail <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-muted mt-5 pt-4">
            <p>
                <i class="bi bi-code-slash me-2"></i>
                Dibuat dengan Laravel Framework
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
