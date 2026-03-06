<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Views Per Halaman - Project Laravel</title>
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
        pre {
            border-radius: 8px;
            margin: 15px 0;
            font-size: 0.8rem;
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
            background-color: #f1f5f9;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            color: #475569;
        }
        .data-flow {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 12px;
            margin: 10px 0;
        }
        .view-card {
            background-color: #f8fafc;
            border-left: 3px solid #9333ea;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 0 8px 8px 0;
        }
        .table th {
            background-color: #f8fafc;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .table td {
            font-size: 0.875rem;
        }
        .variable-badge {
            background-color: #dbeafe;
            color: #1d4ed8;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-section text-white">
        <div class="container">
            <a href="{{ route('dokumentasi.index') }}" class="btn btn-outline-light btn-sm mb-3">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
            <h1 class="display-5 fw-bold">
                <i class="bi bi-file-earmark-code me-3"></i>Dokumentasi Views Per Halaman
            </h1>
            <p class="lead opacity-75 mb-0">Penjelasan spesifik setiap halaman view beserta data yang digunakan</p>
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
                                <i class="bi bi-list-ul me-2"></i>Daftar Halaman
                            </h6>
                            <nav class="nav nav-doc flex-column">
                                <a class="nav-link" href="#dashboard">Dashboard</a>
                                <a class="nav-link" href="#barang-index">Barang Index</a>
                                <a class="nav-link" href="#barang-create">Barang Create/Edit</a>
                                <a class="nav-link" href="#katalog">Katalog</a>
                                <a class="nav-link" href="#cart">Keranjang</a>
                                <a class="nav-link" href="#checkout">Checkout</a>
                                <a class="nav-link" href="#pesanan">Pesanan Saya</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Dashboard -->
                <div class="card card-section" id="dashboard">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>1. Halaman Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/dashboard.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Isi</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$jumlahBarang</span></td>
                                    <td>integer</td>
                                    <td>Jumlah total barang</td>
                                    <td>Kartu statistik "Total Barang"</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$jumlahKategori</span></td>
                                    <td>integer</td>
                                    <td>Jumlah total kategori</td>
                                    <td>Kartu statistik "Total Kategori"</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$jumlahLokasi</span></td>
                                    <td>integer</td>
                                    <td>Jumlah total lokasi</td>
                                    <td>Kartu statistik "Total Lokasi"</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$jumlahUser</span></td>
                                    <td>integer</td>
                                    <td>Jumlah total user</td>
                                    <td>Kartu statistik "Total User"</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$barangTerbaru</span></td>
                                    <td>Collection</td>
                                    <td>5 barang terbaru + relasi</td>
                                    <td>Tabel barang terbaru</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">&lt;!-- Kartu Statistik --&gt;
&lt;div class="row"&gt;
    &lt;div class="col-md-3"&gt;
        &lt;div class="card bg-primary text-white"&gt;
            &lt;div class="card-body"&gt;
                &lt;h5&gt;TOTAL BARANG&lt;/h5&gt;
                &lt;h2&gt;&#123;&#123; $jumlahBarang &#125;&#125;&lt;/h2&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;!-- Kartu lainnya... --&gt;
&lt;/div&gt;

&lt;!-- Tabel Barang Terbaru --&gt;
&lt;table class="table"&gt;
    &lt;thead&gt;
        &lt;tr&gt;
            &lt;th&gt;Kode&lt;/th&gt;
            &lt;th&gt;Nama&lt;/th&gt;
            &lt;th&gt;Kategori&lt;/th&gt;
            &lt;th&gt;Lokasi&lt;/th&gt;
        &lt;/tr&gt;
    &lt;/thead&gt;
    &lt;tbody&gt;
        @@foreach($barangTerbaru as $barang)
            &lt;tr&gt;
                &lt;td&gt;&#123;&#123; $barang->kode_barang &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/td&gt;
                &lt;!-- Akses relasi kategori --&gt;
                &lt;td&gt;&#123;&#123; $barang->kategori->nama_kategori &#125;&#125;&lt;/td&gt;
                &lt;!-- Akses relasi lokasi --&gt;
                &lt;td&gt;&#123;&#123; $barang->lokasi->nama_lokasi &#125;&#125;&lt;/td&gt;
            &lt;/tr&gt;
        @@endforeach
    &lt;/tbody&gt;
&lt;/table&gt;</code></pre>
                    </div>
                </div>

                <!-- Barang Index -->
                <div class="card card-section" id="barang-index">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>2. Halaman Daftar Barang</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/barang/index.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Isi</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$barangs</span></td>
                                    <td>LengthAwarePaginator</td>
                                    <td>Collection barang dengan pagination + relasi kategori & lokasi</td>
                                    <td>Tabel daftar barang + links pagination</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">&lt;!-- Form Pencarian --&gt;
&lt;form action="&#123;&#123; route('barang.index') &#125;&#125;" method="GET"&gt;
    &lt;input type="text" name="search" value="&#123;&#123; request('search') &#125;&#125;" placeholder="Cari..."&gt;
    &lt;button type="submit"&gt;Cari&lt;/button&gt;
&lt;/form&gt;

&lt;!-- Tabel dengan Pagination --&gt;
&lt;table class="table"&gt;
    &lt;thead&gt;
        &lt;tr&gt;
            &lt;th&gt;#&lt;/th&gt;
            &lt;th&gt;Kode&lt;/th&gt;
            &lt;th&gt;Nama&lt;/th&gt;
            &lt;th&gt;Kategori&lt;/th&gt;
            &lt;th&gt;Lokasi&lt;/th&gt;
            &lt;th&gt;Stok&lt;/th&gt;
            &lt;th&gt;Aksi&lt;/th&gt;
        &lt;/tr&gt;
    &lt;/thead&gt;
    &lt;tbody&gt;
        @@forelse($barangs as $index => $barang)
            &lt;tr&gt;
                &lt;!-- Nomor urut dengan pagination --&gt;
                &lt;td&gt;&#123;&#123; $barangs->firstItem() + $index &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->kode_barang &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->kategori->nama_kategori &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->lokasi->nama_lokasi &#125;&#125;&lt;/td&gt;
                &lt;td&gt;&#123;&#123; $barang->jumlah &#125;&#125; &#123;&#123; $barang->satuan &#125;&#125;&lt;/td&gt;
                &lt;td&gt;
                    &lt;a href="&#123;&#123; route('barang.edit', $barang) &#125;&#125;"&gt;Edit&lt;/a&gt;
                    &lt;!-- Form delete --&gt;
                &lt;/td&gt;
            &lt;/tr&gt;
        @@empty
            &lt;tr&gt;
                &lt;td colspan="7" class="text-center"&gt;Data tidak ditemukan&lt;/td&gt;
            &lt;/tr&gt;
        @@endforelse
    &lt;/tbody&gt;
&lt;/table&gt;

&lt;!-- Pagination Links --&gt;
&#123;&#123; $barangs->links() &#125;&#125;</code></pre>

                        <div class="data-flow">
                            <strong><i class="bi bi-lightbulb me-1"></i> Tips:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$barangs->firstItem()</code> - Mendapatkan nomor item pertama di halaman saat ini</li>
                                <li><code>$barangs->links()</code> - Menampilkan link pagination otomatis</li>
                                <li><code>request('search')</code> - Mengambil nilai parameter search dari URL</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Barang Create/Edit -->
                <div class="card card-section" id="barang-create">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>3. Halaman Form Barang (Create/Edit)</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/barang/create.blade.php & edit.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$barang</span></td>
                                    <td>Model Barang</td>
                                    <td>Form binding (kosong untuk create, terisi untuk edit)</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$kategoris</span></td>
                                    <td>Collection</td>
                                    <td>Dropdown pilihan kategori</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$lokasis</span></td>
                                    <td>Collection</td>
                                    <td>Dropdown pilihan lokasi</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">&lt;!-- Form dengan error handling --&gt;
&lt;form action="&#123;&#123; $barang->exists ? route('barang.update', $barang) : route('barang.store') &#125;&#125;"
      method="POST" enctype="multipart/form-data"&gt;
    @@csrf
    @@if($barang->exists)
        @@method('PUT')
    @@endif

    &lt;!-- Input dengan old() untuk form validation --&gt;
    &lt;div class="mb-3"&gt;
        &lt;label&gt;Kode Barang&lt;/label&gt;
        &lt;input type="text" name="kode_barang"
               value="&#123;&#123; old('kode_barang', $barang->kode_barang) &#125;&#125;"
               class="form-control @@error('kode_barang') is-invalid @@enderror"&gt;
        @@error('kode_barang')
            &lt;div class="invalid-feedback"&gt;&#123;&#123; $message &#125;&#125;&lt;/div&gt;
        @@enderror
    &lt;/div&gt;

    &lt;!-- Dropdown Kategori --&gt;
    &lt;div class="mb-3"&gt;
        &lt;label&gt;Kategori&lt;/label&gt;
        &lt;select name="kategori_id" class="form-select"&gt;
            &lt;option value=""&gt;-- Pilih Kategori --&lt;/option&gt;
            @@foreach($kategoris as $kategori)
                &lt;option value="&#123;&#123; $kategori->id &#125;&#125;"
                    &#123;&#123; old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' &#125;&#125;&gt;
                    &#123;&#123; $kategori->nama_kategori &#125;&#125;
                &lt;/option&gt;
            @@endforeach
        &lt;/select&gt;
    &lt;/div&gt;

    &lt;!-- Dropdown Lokasi --&gt;
    &lt;div class="mb-3"&gt;
        &lt;label&gt;Lokasi&lt;/label&gt;
        &lt;select name="lokasi_id" class="form-select"&gt;
            &lt;option value=""&gt;-- Pilih Lokasi --&lt;/option&gt;
            @@foreach($lokasis as $lokasi)
                &lt;option value="&#123;&#123; $lokasi->id &#125;&#125;"
                    &#123;&#123; old('lokasi_id', $barang->lokasi_id) == $lokasi->id ? 'selected' : '' &#125;&#125;&gt;
                    &#123;&#123; $lokasi->nama_lokasi &#125;&#125;
                &lt;/option&gt;
            @@endforeach
        &lt;/select&gt;
    &lt;/div&gt;

    &lt;!-- Upload Gambar --&gt;
    &lt;div class="mb-3"&gt;
        &lt;label&gt;Gambar&lt;/label&gt;
        &lt;input type="file" name="gambar" class="form-control"&gt;
        @@if($barang->gambar)
            &lt;img src="&#123;&#123; asset('gambar-barang/' . $barang->gambar) &#125;&#125;" width="100"&gt;
        @@endif
    &lt;/div&gt;

    &lt;button type="submit" class="btn btn-primary"&gt;Simpan&lt;/button&gt;
&lt;/form&gt;</code></pre>

                        <div class="data-flow">
                            <strong><i class="bi bi-lightbulb me-1"></i> Tips:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>old('field', $default)</code> - Menampilkan nilai lama jika validasi gagal, atau default value</li>
                                <li><code>$barang->exists</code> - Mengecek apakah model sudah tersimpan di database (untuk bedakan create/edit)</li>
                                <li><code>@@error('field')</code> - Menampilkan pesan error untuk field tertentu</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Katalog -->
                <div class="card card-section" id="katalog">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-grid me-2"></i>4. Halaman Katalog (Customer)</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/katalog/index.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$barangs</span></td>
                                    <td>LengthAwarePaginator</td>
                                    <td>Grid produk dengan pagination</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$kategoris</span></td>
                                    <td>Collection</td>
                                    <td>Filter kategori di sidebar</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">&lt;!-- Sidebar Filter Kategori --&gt;
&lt;div class="filter-sidebar"&gt;
    &lt;h6&gt;Filter Kategori&lt;/h6&gt;

    &lt;!-- Link "Semua" dengan pengecekan active --&gt;
    &lt;a href="&#123;&#123; route('katalog.index') &#125;&#125;"
       class="filter-btn &#123;&#123; !request('kategori') ? 'active' : '' &#125;&#125;"&gt;
        Semua
    &lt;/a&gt;

    &lt;!-- Loop kategori --&gt;
    @@foreach($kategoris as $kategori)
        &lt;a href="&#123;&#123; route('katalog.index', ['kategori' => $kategori->id]) &#125;&#125;"
           class="filter-btn &#123;&#123; request('kategori') == $kategori->id ? 'active' : '' &#125;&#125;"&gt;
            &#123;&#123; $kategori->nama_kategori &#125;&#125;
        &lt;/a&gt;
    @@endforeach
&lt;/div&gt;

&lt;!-- Grid Produk --&gt;
&lt;div class="row g-4"&gt;
    @@forelse($barangs as $barang)
        &lt;div class="col-md-4"&gt;
            &lt;div class="product-card"&gt;
                &lt;!-- Badge stok terbatas --&gt;
                @@if($barang->jumlah < 10)
                    &lt;span class="badge bg-danger"&gt;Stok Terbatas&lt;/span&gt;
                @@endif

                &lt;!-- Gambar dengan pengecekan --&gt;
                @@if($barang->gambar)
                    &lt;img src="&#123;&#123; asset('gambar-barang/' . $barang->gambar) &#125;&#125;"&gt;
                @@else
                    &lt;img src="&#123;&#123; asset('images/no-image.png') &#125;&#125;"&gt;
                @@endif

                &lt;div class="product-body"&gt;
                    &lt;!-- Kategori dari relasi --&gt;
                    &lt;span class="category"&gt;
                        &#123;&#123; $barang->kategori->nama_kategori ?? 'Uncategorized' &#125;&#125;
                    &lt;/span&gt;

                    &lt;h6&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/h6&gt;

                    &lt;!-- Harga dengan format Rupiah --&gt;
                    &lt;div class="price"&gt;
                        Rp &#123;&#123; number_format($barang->harga ?? 0, 0, ',', '.') &#125;&#125;
                    &lt;/div&gt;

                    &lt;div class="stock"&gt;Stok: &#123;&#123; $barang->jumlah &#125;&#125;&lt;/div&gt;

                    &lt;!-- Tombol Add to Cart (AJAX) --&gt;
                    &lt;button onclick="addToCart(&#123;&#123; $barang->id &#125;&#125;)"&gt;
                        &lt;i class="bi bi-cart-plus"&gt;&lt;/i&gt; Tambah
                    &lt;/button&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    @@empty
        &lt;div class="col-12 text-center"&gt;
            &lt;p&gt;Tidak ada produk ditemukan&lt;/p&gt;
        &lt;/div&gt;
    @@endforelse
&lt;/div&gt;

&lt;!-- Pagination --&gt;
&#123;&#123; $barangs->withQueryString()->links() &#125;&#125;</code></pre>
                    </div>
                </div>

                <!-- Cart -->
                <div class="card card-section" id="cart">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-cart me-2"></i>5. Halaman Keranjang</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/cart/index.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$carts</span></td>
                                    <td>Collection</td>
                                    <td>Daftar item di keranjang + relasi barang & kategori</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$subtotal</span></td>
                                    <td>integer</td>
                                    <td>Total harga semua item</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">@@if($carts->count() > 0)
    &lt;div class="row"&gt;
        &lt;!-- Daftar Item --&gt;
        &lt;div class="col-lg-8"&gt;
            @@foreach($carts as $cart)
                &lt;div class="cart-item"&gt;
                    &lt;!-- Gambar dari relasi barang --&gt;
                    @@if($cart->barang->gambar)
                        &lt;img src="&#123;&#123; asset('gambar-barang/' . $cart->barang->gambar) &#125;&#125;"&gt;
                    @@endif

                    &lt;div class="info"&gt;
                        &lt;!-- Kategori dari relasi barang->kategori --&gt;
                        &lt;span class="category"&gt;
                            &#123;&#123; $cart->barang->kategori->nama_kategori ?? 'Uncategorized' &#125;&#125;
                        &lt;/span&gt;

                        &lt;h6&gt;&#123;&#123; $cart->barang->nama_barang &#125;&#125;&lt;/h6&gt;

                        &lt;!-- Harga per item --&gt;
                        &lt;div class="price"&gt;
                            Rp &#123;&#123; number_format($cart->barang->harga, 0, ',', '.') &#125;&#125;
                        &lt;/div&gt;

                        &lt;!-- Quantity dari cart --&gt;
                        &lt;div class="quantity"&gt;
                            Qty: &#123;&#123; $cart->quantity &#125;&#125;
                        &lt;/div&gt;

                        &lt;!-- Subtotal per item (hitung di view) --&gt;
                        &lt;div class="subtotal"&gt;
                            Subtotal: Rp &#123;&#123; number_format($cart->quantity * $cart->barang->harga, 0, ',', '.') &#125;&#125;
                        &lt;/div&gt;
                    &lt;/div&gt;

                    &lt;!-- Tombol Hapus --&gt;
                    &lt;form action="&#123;&#123; route('cart.destroy', $cart) &#125;&#125;" method="POST"&gt;
                        @@csrf
                        @@method('DELETE')
                        &lt;button type="submit"&gt;&lt;i class="bi bi-trash"&gt;&lt;/i&gt;&lt;/button&gt;
                    &lt;/form&gt;
                &lt;/div&gt;
            @@endforeach
        &lt;/div&gt;

        &lt;!-- Ringkasan --&gt;
        &lt;div class="col-lg-4"&gt;
            &lt;div class="summary-card"&gt;
                &lt;h5&gt;Ringkasan Belanja&lt;/h5&gt;
                &lt;div class="d-flex justify-content-between"&gt;
                    &lt;span&gt;Total (&#123;&#123; $carts->sum('quantity') &#125;&#125; item)&lt;/span&gt;
                    &lt;span&gt;Rp &#123;&#123; number_format($subtotal, 0, ',', '.') &#125;&#125;&lt;/span&gt;
                &lt;/div&gt;
                &lt;a href="&#123;&#123; route('checkout.index') &#125;&#125;" class="btn btn-primary w-100"&gt;
                    Checkout
                &lt;/a&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
@@else
    &lt;div class="empty-cart text-center"&gt;
        &lt;i class="bi bi-cart-x" style="font-size: 4rem;"&gt;&lt;/i&gt;
        &lt;h5&gt;Keranjang belanja kosong&lt;/h5&gt;
        &lt;a href="&#123;&#123; route('katalog.index') &#125;&#125;"&gt;Mulai Belanja&lt;/a&gt;
    &lt;/div&gt;
@@endif</code></pre>

                        <div class="data-flow">
                            <strong><i class="bi bi-lightbulb me-1"></i> Tips:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$cart->barang->kategori</code> - Akses relasi bertingkat (Cart → Barang → Kategori)</li>
                                <li><code>$carts->sum('quantity')</code> - Collection method untuk menjumlahkan kolom quantity</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Checkout -->
                <div class="card card-section" id="checkout">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bag-check me-2"></i>6. Halaman Checkout</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/checkout/index.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$cartItems</span></td>
                                    <td>Collection</td>
                                    <td>Daftar item yang akan di-checkout</td>
                                </tr>
                                <tr>
                                    <td><span class="variable-badge">$total</span></td>
                                    <td>integer</td>
                                    <td>Total pembayaran</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">&lt;form action="&#123;&#123; route('checkout.store') &#125;&#125;" method="POST"&gt;
    @@csrf

    &lt;div class="row"&gt;
        &lt;!-- Form Data Customer --&gt;
        &lt;div class="col-lg-7"&gt;
            &lt;h5&gt;Data Penerima&lt;/h5&gt;

            &lt;div class="mb-3"&gt;
                &lt;label&gt;Nama Lengkap&lt;/label&gt;
                &lt;input type="text" name="nama_lengkap"
                       value="&#123;&#123; old('nama_lengkap', auth()->user()->name) &#125;&#125;"
                       class="form-control @@error('nama_lengkap') is-invalid @@enderror"&gt;
            &lt;/div&gt;

            &lt;div class="mb-3"&gt;
                &lt;label&gt;Email&lt;/label&gt;
                &lt;input type="email" name="email"
                       value="&#123;&#123; old('email', auth()->user()->email) &#125;&#125;"&gt;
            &lt;/div&gt;

            &lt;!-- Metode Pembayaran --&gt;
            &lt;h5&gt;Metode Pembayaran&lt;/h5&gt;
            &lt;div class="payment-methods"&gt;
                &lt;label class="payment-option"&gt;
                    &lt;input type="radio" name="metode_pembayaran" value="transfer_bca"&gt;
                    &lt;span&gt;Transfer BCA&lt;/span&gt;
                &lt;/label&gt;
                &lt;label class="payment-option"&gt;
                    &lt;input type="radio" name="metode_pembayaran" value="transfer_bni"&gt;
                    &lt;span&gt;Transfer BNI&lt;/span&gt;
                &lt;/label&gt;
                &lt;!-- ... bank lainnya --&gt;
            &lt;/div&gt;
        &lt;/div&gt;

        &lt;!-- Ringkasan Order --&gt;
        &lt;div class="col-lg-5"&gt;
            &lt;div class="order-summary"&gt;
                &lt;h5&gt;Ringkasan Pesanan&lt;/h5&gt;

                @@foreach($cartItems as $item)
                    &lt;div class="order-item"&gt;
                        &lt;span&gt;&#123;&#123; $item->barang->nama_barang &#125;&#125; x &#123;&#123; $item->quantity &#125;&#125;&lt;/span&gt;
                        &lt;span&gt;Rp &#123;&#123; number_format($item->quantity * $item->barang->harga, 0, ',', '.') &#125;&#125;&lt;/span&gt;
                    &lt;/div&gt;
                @@endforeach

                &lt;hr&gt;
                &lt;div class="total"&gt;
                    &lt;strong&gt;Total&lt;/strong&gt;
                    &lt;strong&gt;Rp &#123;&#123; number_format($total, 0, ',', '.') &#125;&#125;&lt;/strong&gt;
                &lt;/div&gt;

                &lt;button type="submit" class="btn btn-primary w-100 mt-3"&gt;
                    Buat Pesanan
                &lt;/button&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/form&gt;</code></pre>
                    </div>
                </div>

                <!-- Pesanan -->
                <div class="card card-section" id="pesanan">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>7. Halaman Pesanan Saya</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/pesanan/index.blade.php
                        </span>

                        <h6 class="section-title">Data yang Diterima dari Controller</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Variabel</th>
                                    <th>Tipe</th>
                                    <th>Digunakan Untuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="variable-badge">$pesanans</span></td>
                                    <td>Collection</td>
                                    <td>Daftar pesanan user yang login</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Cara Menampilkan di View</h6>
<pre><code class="language-html">@@forelse($pesanans as $pesanan)
    &lt;div class="order-card"&gt;
        &lt;div class="order-header"&gt;
            &lt;span&gt;Order ID: &#123;&#123; $pesanan->order_id &#125;&#125;&lt;/span&gt;
            &lt;span&gt;&#123;&#123; $pesanan->created_at->format('d M Y, H:i') &#125;&#125;&lt;/span&gt;
        &lt;/div&gt;

        &lt;!-- Status Badge dengan kondisional --&gt;
        &lt;div class="order-status"&gt;
            @@if($pesanan->status == 'pending')
                &lt;span class="badge bg-warning"&gt;Menunggu Pembayaran&lt;/span&gt;
            @@elseif($pesanan->status == 'menunggu_konfirmasi')
                &lt;span class="badge bg-info"&gt;Menunggu Konfirmasi&lt;/span&gt;
            @@elseif($pesanan->status == 'berhasil')
                &lt;span class="badge bg-success"&gt;Pembayaran Berhasil&lt;/span&gt;
            @@elseif($pesanan->status == 'gagal')
                &lt;span class="badge bg-danger"&gt;Pembayaran Gagal&lt;/span&gt;
            @@endif
        &lt;/div&gt;

        &lt;!-- Loop items (disimpan sebagai JSON di database) --&gt;
        &lt;div class="order-items"&gt;
            @@foreach($pesanan->items as $item)
                &lt;div class="item"&gt;
                    &lt;span&gt;&#123;&#123; $item['nama'] &#125;&#125; x &#123;&#123; $item['quantity'] &#125;&#125;&lt;/span&gt;
                    &lt;span&gt;Rp &#123;&#123; number_format($item['subtotal'], 0, ',', '.') &#125;&#125;&lt;/span&gt;
                &lt;/div&gt;
            @@endforeach
        &lt;/div&gt;

        &lt;div class="order-total"&gt;
            &lt;strong&gt;Total: Rp &#123;&#123; number_format($pesanan->total_amount, 0, ',', '.') &#125;&#125;&lt;/strong&gt;
        &lt;/div&gt;

        &lt;!-- Status Pengiriman --&gt;
        @@if($pesanan->status == 'berhasil')
            &lt;div class="shipping-status"&gt;
                &lt;h6&gt;Status Pengiriman&lt;/h6&gt;
                @@if($pesanan->status_pengiriman == 'pending')
                    &lt;span class="badge bg-secondary"&gt;Menunggu Proses&lt;/span&gt;
                @@elseif($pesanan->status_pengiriman == 'dikemas')
                    &lt;span class="badge bg-info"&gt;Sedang Dikemas&lt;/span&gt;
                @@elseif($pesanan->status_pengiriman == 'dikirim')
                    &lt;span class="badge bg-primary"&gt;Dalam Pengiriman&lt;/span&gt;
                @@elseif($pesanan->status_pengiriman == 'diterima')
                    &lt;span class="badge bg-success"&gt;Diterima&lt;/span&gt;
                @@endif
            &lt;/div&gt;
        @@endif
    &lt;/div&gt;
@@empty
    &lt;div class="text-center py-5"&gt;
        &lt;p&gt;Belum ada pesanan&lt;/p&gt;
    &lt;/div&gt;
@@endforelse</code></pre>

                        <div class="data-flow">
                            <strong><i class="bi bi-lightbulb me-1"></i> Tips:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$pesanan->items</code> - Kolom JSON yang di-cast ke array di model Pembayaran</li>
                                <li><code>$item['nama']</code> - Akses array menggunakan bracket notation (karena items adalah array)</li>
                                <li><code>$pesanan->created_at->format()</code> - Carbon date formatting</li>
                            </ul>
                        </div>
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
