<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Migrations - Project Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/github-dark.min.css">
    <style>
        body {
            background-color: #f8fafc;
        }
        .header-section {
            background-color: #1e293b;
            padding: 50px 0;
            margin-bottom: 40px;
        }
        .card-section {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            margin-bottom: 24px;
        }
        .card-section .card-header {
            background-color: #1e293b;
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
        }
        .section-title {
            color: #1e293b;
            font-weight: 600;
            border-left: 3px solid #3b82f6;
            padding-left: 12px;
            margin: 20px 0 15px 0;
        }
        .table-columns {
            font-size: 0.9rem;
        }
        .table-columns th {
            background-color: #f8f9fa;
        }
        .badge-type {
            font-size: 0.75rem;
            padding: 5px 10px;
        }
        pre {
            border-radius: 10px;
            margin: 15px 0;
        }
        .sidebar {
            position: sticky;
            top: 20px;
        }
        .nav-doc .nav-link {
            color: #64748b;
            padding: 8px 12px;
            border-left: 2px solid transparent;
            font-size: 0.875rem;
        }
        .nav-doc .nav-link:hover,
        .nav-doc .nav-link.active {
            color: #3b82f6;
            background-color: #eff6ff;
            border-left-color: #3b82f6;
        }
        .file-badge {
            font-family: monospace;
            background-color: #e9ecef;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-section text-white">
        <div class="container">
            <a href="{{ route('dokumentasi.index') }}" class="btn btn-light btn-sm mb-3">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <h1 class="display-4 fw-bold">
                <i class="bi bi-database me-3"></i>Dokumentasi Migrations
            </h1>
            <p class="lead opacity-75">Penjelasan lengkap tentang struktur database dan migration pada project ini</p>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="card card-section">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-list-ul me-2"></i>Daftar Isi
                            </h6>
                            <nav class="nav nav-doc flex-column">
                                <a class="nav-link" href="#users">Table Users</a>
                                <a class="nav-link" href="#kategoris">Table Kategoris</a>
                                <a class="nav-link" href="#lokasis">Table Lokasis</a>
                                <a class="nav-link" href="#barangs">Table Barangs</a>
                                <a class="nav-link" href="#carts">Table Carts</a>
                                <a class="nav-link" href="#pembayarans">Table Pembayarans</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Table Users -->
                <div class="card card-section" id="users">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-people me-2"></i>1. Migration Table Users</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>0001_01_01_000000_create_users_table.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>users</code> pada database. Tabel ini digunakan untuk menyimpan data pengguna aplikasi.</p>

                        <h5 class="section-title">Struktur Kolom</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key, ID unik untuk setiap user</td>
                                </tr>
                                <tr>
                                    <td><code>name</code></td>
                                    <td><span class="badge bg-success badge-type">string</span></td>
                                    <td>Nama user</td>
                                </tr>
                                <tr>
                                    <td><code>email</code></td>
                                    <td><span class="badge bg-success badge-type">string unique</span></td>
                                    <td>Email user, harus unik</td>
                                </tr>
                                <tr>
                                    <td><code>email_verified_at</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">timestamp nullable</span></td>
                                    <td>Waktu verifikasi email</td>
                                </tr>
                                <tr>
                                    <td><code>password</code></td>
                                    <td><span class="badge bg-success badge-type">string</span></td>
                                    <td>Password user (di-hash)</td>
                                </tr>
                                <tr>
                                    <td><code>remember_token</code></td>
                                    <td><span class="badge bg-secondary badge-type">string(100)</span></td>
                                    <td>Token untuk fitur "remember me"</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

                <!-- Table Kategoris -->
                <div class="card card-section" id="kategoris">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-tags me-2"></i>2. Migration Table Kategoris</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>2025_09_22_053315_create_kategoris_table.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>kategoris</code> yang berfungsi menyimpan data kategori barang.</p>

                        <h5 class="section-title">Struktur Kolom</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key</td>
                                </tr>
                                <tr>
                                    <td><code>nama_kategori</code></td>
                                    <td><span class="badge bg-success badge-type">string(100)</span></td>
                                    <td>Nama kategori (max 100 karakter)</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('kategoris', function (Blueprint $table) {
    $table->id();
    $table->string('nama_kategori', 100);
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

                <!-- Table Lokasis -->
                <div class="card card-section" id="lokasis">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-geo-alt me-2"></i>3. Migration Table Lokasis</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>2025_09_22_053433_create_lokasis_table.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>lokasis</code> yang berfungsi menyimpan data lokasi penyimpanan barang.</p>

                        <h5 class="section-title">Struktur Kolom</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key</td>
                                </tr>
                                <tr>
                                    <td><code>nama_lokasi</code></td>
                                    <td><span class="badge bg-success badge-type">string(100)</span></td>
                                    <td>Nama lokasi (max 100 karakter)</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('lokasis', function (Blueprint $table) {
    $table->id();
    $table->string('nama_lokasi', 100);
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

                <!-- Table Barangs -->
                <div class="card card-section" id="barangs">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>4. Migration Table Barangs</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>2025_09_22_053502_create_barangs_table.php
                        </p>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Catatan:</strong> Tabel ini memiliki beberapa migration tambahan:
                            <ul class="mb-0 mt-2">
                                <li>2025_10_13_000001_add_sumber_dana_to_barangs_table.php</li>
                                <li>2026_01_22_102522_add_harga_to_barangs_table.php</li>
                                <li>2026_01_22_120000_remove_kondisi_from_barangs_table.php</li>
                            </ul>
                        </div>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>barangs</code> yang merupakan tabel inti untuk menyimpan data barang/inventaris.</p>

                        <h5 class="section-title">Struktur Kolom (Final)</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key</td>
                                </tr>
                                <tr>
                                    <td><code>kode_barang</code></td>
                                    <td><span class="badge bg-success badge-type">string(50) unique</span></td>
                                    <td>Kode barang yang unik</td>
                                </tr>
                                <tr>
                                    <td><code>nama_barang</code></td>
                                    <td><span class="badge bg-success badge-type">string(150)</span></td>
                                    <td>Nama barang</td>
                                </tr>
                                <tr>
                                    <td><code>kategori_id</code></td>
                                    <td><span class="badge bg-danger badge-type">foreign key</span></td>
                                    <td>FK ke tabel kategoris (cascade update, restrict delete)</td>
                                </tr>
                                <tr>
                                    <td><code>lokasi_id</code></td>
                                    <td><span class="badge bg-danger badge-type">foreign key</span></td>
                                    <td>FK ke tabel lokasis (cascade update, restrict delete)</td>
                                </tr>
                                <tr>
                                    <td><code>jumlah</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">integer default(0)</span></td>
                                    <td>Jumlah stok barang</td>
                                </tr>
                                <tr>
                                    <td><code>satuan</code></td>
                                    <td><span class="badge bg-success badge-type">string(20)</span></td>
                                    <td>Satuan barang (unit, pcs, kg, dll)</td>
                                </tr>
                                <tr>
                                    <td><code>harga</code></td>
                                    <td><span class="badge bg-success badge-type">decimal(15,2)</span></td>
                                    <td>Harga barang <span class="badge bg-secondary">Ditambahkan</span></td>
                                </tr>
                                <tr>
                                    <td><code>tanggal_pengadaan</code></td>
                                    <td><span class="badge bg-info badge-type">date</span></td>
                                    <td>Tanggal pengadaan/pembelian</td>
                                </tr>
                                <tr>
                                    <td><code>sumber_dana</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">enum</span></td>
                                    <td>Sumber dana (anggaran_pemerintah, swadaya, donatur) <span class="badge bg-secondary">Ditambahkan</span></td>
                                </tr>
                                <tr>
                                    <td><code>gambar</code></td>
                                    <td><span class="badge bg-secondary badge-type">string nullable</span></td>
                                    <td>Path file gambar barang</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Perubahan:</strong> Kolom <code>kondisi</code> (dengan nilai 'Baik', 'Rusak Ringan', 'Rusak Berat') telah <strong>dihapus</strong> pada migration 2026_01_22_120000.
                        </div>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('barangs', function (Blueprint $table) {
    $table->id();
    $table->string('kode_barang', 50)->unique();
    $table->string('nama_barang', 150);

    $table->foreignId('kategori_id')
        ->constrained('kategoris')
        ->onUpdate('cascade')
        ->onDelete('restrict');

    $table->foreignId('lokasi_id')
        ->constrained('lokasis')
        ->onUpdate('cascade')
        ->onDelete('restrict');

    $table->integer('jumlah')->default(0);
    $table->string('satuan', 20);
    $table->date('tanggal_pengadaan');
    $table->string('gambar')->nullable();
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

                <!-- Table Carts -->
                <div class="card card-section" id="carts">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-cart me-2"></i>5. Migration Table Carts</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>2026_01_22_095536_create_carts_table.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>carts</code> yang berfungsi menyimpan data keranjang belanja pengguna sebelum checkout.</p>

                        <h5 class="section-title">Struktur Kolom</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key</td>
                                </tr>
                                <tr>
                                    <td><code>user_id</code></td>
                                    <td><span class="badge bg-danger badge-type">foreign key</span></td>
                                    <td>FK ke tabel users (cascade delete)</td>
                                </tr>
                                <tr>
                                    <td><code>barang_id</code></td>
                                    <td><span class="badge bg-danger badge-type">foreign key</span></td>
                                    <td>FK ke tabel barangs (cascade delete)</td>
                                </tr>
                                <tr>
                                    <td><code>quantity</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">integer default(1)</span></td>
                                    <td>Jumlah barang di keranjang</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('carts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('barang_id')->constrained()->onDelete('cascade');
    $table->integer('quantity')->default(1);
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

                <!-- Table Pembayarans -->
                <div class="card card-section" id="pembayarans">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-credit-card me-2"></i>6. Migration Table Pembayarans</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>2026_01_22_101555_create_pembayarans_table.php
                        </p>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Catatan:</strong> Tabel ini memiliki migration tambahan:
                            <ul class="mb-0 mt-2">
                                <li>2026_01_22_160000_add_status_pengiriman_to_pembayarans.php</li>
                            </ul>
                        </div>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Migration ini digunakan untuk membuat tabel <code>pembayarans</code> yang berfungsi menyimpan data transaksi pembayaran dan pemesanan.</p>

                        <h5 class="section-title">Struktur Kolom (Final)</h5>
                        <table class="table table-bordered table-columns">
                            <thead>
                                <tr>
                                    <th>Kolom</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>id</code></td>
                                    <td><span class="badge bg-primary badge-type">bigint auto_increment</span></td>
                                    <td>Primary key</td>
                                </tr>
                                <tr>
                                    <td><code>order_id</code></td>
                                    <td><span class="badge bg-success badge-type">string unique</span></td>
                                    <td>ID order unik (ORD-001, ORD-002, dll)</td>
                                </tr>
                                <tr>
                                    <td><code>user_id</code></td>
                                    <td><span class="badge bg-danger badge-type">foreign key</span></td>
                                    <td>FK ke tabel users (cascade delete)</td>
                                </tr>
                                <tr class="table-secondary">
                                    <td colspan="3"><strong>Informasi Customer</strong></td>
                                </tr>
                                <tr>
                                    <td><code>nama_lengkap</code></td>
                                    <td><span class="badge bg-success badge-type">string</span></td>
                                    <td>Nama lengkap pembeli</td>
                                </tr>
                                <tr>
                                    <td><code>email</code></td>
                                    <td><span class="badge bg-success badge-type">string</span></td>
                                    <td>Email pembeli</td>
                                </tr>
                                <tr>
                                    <td><code>telepon</code></td>
                                    <td><span class="badge bg-success badge-type">string</span></td>
                                    <td>Nomor telepon pembeli</td>
                                </tr>
                                <tr>
                                    <td><code>alamat</code></td>
                                    <td><span class="badge bg-success badge-type">text</span></td>
                                    <td>Alamat lengkap pembeli</td>
                                </tr>
                                <tr class="table-secondary">
                                    <td colspan="3"><strong>Informasi Pembayaran</strong></td>
                                </tr>
                                <tr>
                                    <td><code>total_amount</code></td>
                                    <td><span class="badge bg-success badge-type">decimal(15,2)</span></td>
                                    <td>Total jumlah pembayaran</td>
                                </tr>
                                <tr>
                                    <td><code>metode_pembayaran</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">enum</span></td>
                                    <td>Metode: transfer_bca, transfer_bni, transfer_mandiri, transfer_bri</td>
                                </tr>
                                <tr>
                                    <td><code>bank_tujuan</code></td>
                                    <td><span class="badge bg-secondary badge-type">string nullable</span></td>
                                    <td>Nama bank tujuan transfer</td>
                                </tr>
                                <tr>
                                    <td><code>status</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">enum default('pending')</span></td>
                                    <td>Status: pending, berhasil, gagal</td>
                                </tr>
                                <tr>
                                    <td><code>status_pengiriman</code></td>
                                    <td><span class="badge bg-warning text-dark badge-type">enum default('pending')</span></td>
                                    <td>Status: pending, dikemas, dikirim, diterima <span class="badge bg-secondary">Ditambahkan</span></td>
                                </tr>
                                <tr>
                                    <td><code>bukti_pembayaran</code></td>
                                    <td><span class="badge bg-secondary badge-type">string nullable</span></td>
                                    <td>Path file bukti pembayaran</td>
                                </tr>
                                <tr class="table-secondary">
                                    <td colspan="3"><strong>Informasi Order</strong></td>
                                </tr>
                                <tr>
                                    <td><code>items</code></td>
                                    <td><span class="badge bg-info badge-type">json</span></td>
                                    <td>Data item yang dipesan (array of objects)</td>
                                </tr>
                                <tr>
                                    <td><code>catatan</code></td>
                                    <td><span class="badge bg-secondary badge-type">text nullable</span></td>
                                    <td>Catatan tambahan dari pembeli</td>
                                </tr>
                                <tr>
                                    <td><code>created_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu pembuatan data</td>
                                </tr>
                                <tr>
                                    <td><code>updated_at</code></td>
                                    <td><span class="badge bg-info badge-type">timestamp</span></td>
                                    <td>Waktu update data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">Schema::create('pembayarans', function (Blueprint $table) {
    $table->id();
    $table->string('order_id')->unique();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');

    // Customer info
    $table->string('nama_lengkap');
    $table->string('email');
    $table->string('telepon');
    $table->text('alamat');

    // Payment info
    $table->decimal('total_amount', 15, 2);
    $table->enum('metode_pembayaran', ['transfer_bca', 'transfer_bni', 'transfer_mandiri', 'transfer_bri']);
    $table->string('bank_tujuan')->nullable();
    $table->enum('status', ['pending', 'berhasil', 'gagal'])->default('pending');

    // Proof of payment
    $table->string('bukti_pembayaran')->nullable();

    // Order items (JSON)
    $table->json('items');

    $table->text('catatan')->nullable();
    $table->timestamps();
});</code></pre>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>
</body>
</html>
