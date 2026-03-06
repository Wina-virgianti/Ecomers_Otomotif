<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Views - Project Laravel</title>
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
            font-size: 0.875rem;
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
        .concept-box {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
            border-left: 3px solid #3b82f6;
        }
        .concept-title {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .syntax-badge {
            background-color: #1e293b;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-family: monospace;
        }
        .output-box {
            background-color: #1e293b;
            color: #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            font-family: monospace;
            font-size: 0.875rem;
        }
        .arrow-flow {
            text-align: center;
            padding: 8px;
            color: #3b82f6;
            font-size: 1.25rem;
        }
        .table th {
            background-color: #f8fafc;
            font-weight: 600;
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
                <i class="bi bi-window me-3"></i>Dokumentasi Views
            </h1>
            <p class="lead opacity-75 mb-0">Penjelasan tentang Blade Template, pengambilan data, looping, dan styling</p>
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
                                <a class="nav-link" href="#konsep">Konsep Blade Template</a>
                                <a class="nav-link" href="#layout">Layout & Extends</a>
                                <a class="nav-link" href="#pengambilan-data">Pengambilan Data</a>
                                <a class="nav-link" href="#looping">Looping Data</a>
                                <a class="nav-link" href="#kondisional">Kondisional</a>
                                <a class="nav-link" href="#component">Blade Component</a>
                                <a class="nav-link" href="#styling">Styling CSS</a>
                                <a class="nav-link" href="#contoh-view">Contoh View Lengkap</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Konsep Blade Template -->
                <div class="card card-section" id="konsep">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-code me-2"></i>1. Konsep Blade Template</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Apa itu Blade?</h6>
                        <p>Blade adalah template engine bawaan Laravel yang memungkinkan kita menulis kode PHP dengan syntax yang lebih bersih. File Blade menggunakan ekstensi <code>.blade.php</code>.</p>

                        <div class="concept-box">
                            <div class="concept-title"><i class="bi bi-lightbulb me-2"></i>Keuntungan Blade</div>
                            <ul class="mb-0 small">
                                <li>Syntax yang lebih bersih dan mudah dibaca</li>
                                <li>Template inheritance (extends & section)</li>
                                <li>Component reusable</li>
                                <li>Directive khusus (@@if, @@foreach, @@auth, dll)</li>
                                <li>Otomatis melakukan escape XSS pada output</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Syntax Dasar Blade</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Syntax</th>
                                    <th>Fungsi</th>
                                    <th>Contoh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="syntax-badge">&#123;&#123; &#125;&#125;</span></td>
                                    <td>Menampilkan data (escaped)</td>
                                    <td><code>&#123;&#123; $barang->nama &#125;&#125;</code></td>
                                </tr>
                                <tr>
                                    <td><span class="syntax-badge">&#123;!! !!&#125;</span></td>
                                    <td>Menampilkan data (unescaped/HTML)</td>
                                    <td><code>&#123;!! $html !!&#125;</code></td>
                                </tr>
                                <tr>
                                    <td><span class="syntax-badge">@@directive</span></td>
                                    <td>Blade directive</td>
                                    <td><code>@@foreach, @@if, @@auth</code></td>
                                </tr>
                                <tr>
                                    <td><span class="syntax-badge">&#123;&#123;-- --&#125;&#125;</span></td>
                                    <td>Komentar Blade</td>
                                    <td><code>&#123;&#123;-- Komentar --&#125;&#125;</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Layout & Extends -->
                <div class="card card-section" id="layout">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-layers me-2"></i>2. Layout & Extends</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Konsep Template Inheritance</h6>
                        <p>Blade memungkinkan kita membuat layout master yang dapat di-extend oleh view lain.</p>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="concept-box text-center">
                                    <strong>Layout Master</strong>
                                    <div class="small text-muted">layouts/app.blade.php</div>
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-center justify-content-center">
                                <i class="bi bi-arrow-right text-primary"></i>
                            </div>
                            <div class="col-md-7">
                                <div class="concept-box text-center">
                                    <strong>Child Views</strong>
                                    <div class="small text-muted">barang/index.blade.php, kategori/index.blade.php, dll</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="section-title">File Layout Master</h6>
                        <span class="file-badge mb-2 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/layouts/app.blade.php
                        </span>

<pre><code class="language-html">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;@@yield('title') - InvenBar&lt;/title&gt;
    &lt;link href="bootstrap.min.css" rel="stylesheet"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;!-- Navbar --&gt;
    @@include('layouts.navbar')

    &lt;!-- Konten halaman --&gt;
    &lt;main&gt;
        @@yield('content')
    &lt;/main&gt;

    &lt;!-- Scripts --&gt;
    @@stack('scripts')
&lt;/body&gt;
&lt;/html&gt;</code></pre>

                        <h6 class="section-title">Child View (Extends Layout)</h6>
                        <span class="file-badge mb-2 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/barang/index.blade.php
                        </span>

<pre><code class="language-html">@@extends('layouts.app')

@@section('title', 'Daftar Barang')

@@section('content')
    &lt;div class="container"&gt;
        &lt;h1&gt;Daftar Barang&lt;/h1&gt;
        &lt;!-- Isi halaman --&gt;
    &lt;/div&gt;
@@endsection

@@push('scripts')
    &lt;script&gt;
        // Custom JS untuk halaman ini
    &lt;/script&gt;
@@endpush</code></pre>

                        <h6 class="section-title">Penjelasan Directive</h6>
                        <table class="table table-bordered table-sm">
                            <tbody>
                                <tr>
                                    <td><code>@@extends('layout')</code></td>
                                    <td>Meng-extend layout master</td>
                                </tr>
                                <tr>
                                    <td><code>@@yield('name')</code></td>
                                    <td>Placeholder untuk konten dari child view</td>
                                </tr>
                                <tr>
                                    <td><code>@@section('name')</code></td>
                                    <td>Mengisi placeholder @@yield</td>
                                </tr>
                                <tr>
                                    <td><code>@@include('view')</code></td>
                                    <td>Menyertakan view lain (partial)</td>
                                </tr>
                                <tr>
                                    <td><code>@@push / @@stack</code></td>
                                    <td>Menambahkan konten ke stack (scripts, styles)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pengambilan Data -->
                <div class="card card-section" id="pengambilan-data">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-database me-2"></i>3. Pengambilan Data</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Alur Data: Controller ke View</h6>

                        <div class="row text-center mb-4">
                            <div class="col">
                                <div class="concept-box">
                                    <strong>Controller</strong>
                                    <div class="small text-muted">Query database</div>
                                </div>
                            </div>
                            <div class="col-auto d-flex align-items-center">
                                <i class="bi bi-arrow-right text-primary fs-4"></i>
                            </div>
                            <div class="col">
                                <div class="concept-box">
                                    <strong>View</strong>
                                    <div class="small text-muted">Tampilkan data</div>
                                </div>
                            </div>
                        </div>

                        <h6 class="section-title">Di Controller</h6>
<pre><code class="language-php">// BarangController.php
public function index()
{
    // Query data dari database
    $barangs = Barang::with(['kategori', 'lokasi'])->paginate(10);

    // Kirim ke view dengan compact()
    return view('barang.index', compact('barangs'));
}</code></pre>

                        <h6 class="section-title">Di View</h6>
<pre><code class="language-html">&lt;!-- Akses data yang dikirim dari controller --&gt;
&lt;h1&gt;Daftar Barang&lt;/h1&gt;

&lt;!-- Akses properti langsung --&gt;
&lt;p&gt;Kode: &#123;&#123; $barang->kode_barang &#125;&#125;&lt;/p&gt;
&lt;p&gt;Nama: &#123;&#123; $barang->nama_barang &#125;&#125;&lt;/p&gt;
&lt;p&gt;Harga: Rp &#123;&#123; number_format($barang->harga, 0, ',', '.') &#125;&#125;&lt;/p&gt;

&lt;!-- Akses relasi (kategori, lokasi) --&gt;
&lt;p&gt;Kategori: &#123;&#123; $barang->kategori->nama_kategori &#125;&#125;&lt;/p&gt;
&lt;p&gt;Lokasi: &#123;&#123; $barang->lokasi->nama_lokasi &#125;&#125;&lt;/p&gt;</code></pre>

                        <h6 class="section-title">Helper Function Format Data</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Fungsi</th>
                                    <th>Kegunaan</th>
                                    <th>Contoh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>number_format()</code></td>
                                    <td>Format angka</td>
                                    <td>Rp 150.000</td>
                                </tr>
                                <tr>
                                    <td><code>Str::limit()</code></td>
                                    <td>Potong teks</td>
                                    <td>"Deskripsi panjan..."</td>
                                </tr>
                                <tr>
                                    <td><code>Carbon::parse()</code></td>
                                    <td>Format tanggal</td>
                                    <td>24 Jan 2026</td>
                                </tr>
                                <tr>
                                    <td><code>asset()</code></td>
                                    <td>URL file public</td>
                                    <td>/gambar-barang/foto.jpg</td>
                                </tr>
                                <tr>
                                    <td><code>route()</code></td>
                                    <td>Generate URL route</td>
                                    <td>/barang/1/edit</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Looping Data -->
                <div class="card card-section" id="looping">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>4. Looping Data</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">@@foreach - @@endforeach</h6>
                        <p>Digunakan untuk melakukan loop pada collection/array data.</p>

<pre><code class="language-html">@@foreach ($barangs as $barang)
    &lt;tr&gt;
        &lt;td&gt;&#123;&#123; $barang->kode_barang &#125;&#125;&lt;/td&gt;
        &lt;td&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/td&gt;
        &lt;td&gt;&#123;&#123; $barang->kategori->nama_kategori &#125;&#125;&lt;/td&gt;
        &lt;td&gt;Rp &#123;&#123; number_format($barang->harga, 0, ',', '.') &#125;&#125;&lt;/td&gt;
    &lt;/tr&gt;
@@endforeach</code></pre>

                        <h6 class="section-title">@@forelse - @@empty - @@endforelse</h6>
                        <p>Seperti @@foreach, tapi dengan fallback jika data kosong.</p>

<pre><code class="language-html">@@forelse ($barangs as $index => $barang)
    &lt;tr&gt;
        &lt;td&gt;&#123;&#123; $barangs->firstItem() + $index &#125;&#125;&lt;/td&gt;
        &lt;td&gt;&#123;&#123; $barang->kode_barang &#125;&#125;&lt;/td&gt;
        &lt;td&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/td&gt;
        &lt;td&gt;Rp &#123;&#123; number_format($barang->harga, 0, ',', '.') &#125;&#125;&lt;/td&gt;
    &lt;/tr&gt;
@@empty
    &lt;tr&gt;
        &lt;td colspan="4" class="text-center"&gt;
            &lt;div class="alert alert-warning"&gt;Data barang belum tersedia.&lt;/div&gt;
        &lt;/td&gt;
    &lt;/tr&gt;
@@endforelse</code></pre>

                        <h6 class="section-title">Loop Variable ($loop)</h6>
                        <p>Di dalam loop, Blade menyediakan variabel <code>$loop</code>:</p>

                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Properti</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><code>$loop->index</code></td><td>Index iterasi saat ini (mulai dari 0)</td></tr>
                                <tr><td><code>$loop->iteration</code></td><td>Iterasi saat ini (mulai dari 1)</td></tr>
                                <tr><td><code>$loop->first</code></td><td>True jika iterasi pertama</td></tr>
                                <tr><td><code>$loop->last</code></td><td>True jika iterasi terakhir</td></tr>
                                <tr><td><code>$loop->count</code></td><td>Total jumlah item</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Kondisional -->
                <div class="card card-section" id="kondisional">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-signpost-split me-2"></i>5. Kondisional</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">@@if - @@elseif - @@else - @@endif</h6>

<pre><code class="language-html">@@if($barang->jumlah < 10)
    &lt;span class="badge bg-danger"&gt;Stok Terbatas&lt;/span&gt;
@@elseif($barang->jumlah < 50)
    &lt;span class="badge bg-warning"&gt;Stok Menipis&lt;/span&gt;
@@else
    &lt;span class="badge bg-success"&gt;Tersedia&lt;/span&gt;
@@endif</code></pre>

                        <h6 class="section-title">@@isset dan @@empty</h6>
<pre><code class="language-html">@@isset($barang->gambar)
    &lt;img src="&#123;&#123; asset('gambar-barang/' . $barang->gambar) &#125;&#125;"&gt;
@@else
    &lt;img src="&#123;&#123; asset('images/no-image.png') &#125;&#125;"&gt;
@@endisset</code></pre>

                        <h6 class="section-title">@@auth dan @@guest</h6>
<pre><code class="language-html">@@auth
    &lt;!-- Tampil jika user sudah login --&gt;
    &lt;span&gt;Halo, &#123;&#123; auth()->user()->name &#125;&#125;&lt;/span&gt;
    &lt;a href="&#123;&#123; route('logout') &#125;&#125;"&gt;Logout&lt;/a&gt;
@@endauth

@@guest
    &lt;!-- Tampil jika user belum login --&gt;
    &lt;a href="&#123;&#123; route('login') &#125;&#125;"&gt;Login&lt;/a&gt;
@@endguest</code></pre>

                        <h6 class="section-title">@@role (Spatie Permission)</h6>
<pre><code class="language-html">@@role('admin')
    &lt;!-- Hanya tampil untuk admin --&gt;
    &lt;a href="&#123;&#123; route('user.index') &#125;&#125;"&gt;Kelola User&lt;/a&gt;
@@endrole

@@hasanyrole('admin|petugas')
    &lt;!-- Tampil untuk admin atau petugas --&gt;
    &lt;a href="&#123;&#123; route('barang.index') &#125;&#125;"&gt;Kelola Barang&lt;/a&gt;
@@endhasanyrole</code></pre>
                    </div>
                </div>

                <!-- Blade Component -->
                <div class="card card-section" id="component">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-puzzle me-2"></i>6. Blade Component</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Apa itu Blade Component?</h6>
                        <p>Component adalah potongan UI yang dapat digunakan ulang di berbagai view.</p>

                        <h6 class="section-title">Struktur File Component</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>File</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>app/View/Components/NamaComponent.php</code></td>
                                    <td>Class component (logic)</td>
                                </tr>
                                <tr>
                                    <td><code>resources/views/components/nama-component.blade.php</code></td>
                                    <td>View component (tampilan)</td>
                                </tr>
                            </tbody>
                        </table>

                        <h6 class="section-title">Contoh: Component Kartu Total</h6>
                        <span class="file-badge mb-2 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/components/kartu-total.blade.php
                        </span>

<pre><code class="language-html">&lt;div class="card bg-&#123;&#123; $color &#125;&#125;"&gt;
    &lt;div class="card-body text-white"&gt;
        &lt;div class="d-flex justify-content-between"&gt;
            &lt;div&gt;
                &lt;h5&gt;&#123;&#123; $text &#125;&#125;&lt;/h5&gt;
                &lt;h2&gt;&#123;&#123; $total &#125;&#125;&lt;/h2&gt;
            &lt;/div&gt;
            &lt;i class="bi &#123;&#123; $icon &#125;&#125; fs-1"&gt;&lt;/i&gt;
        &lt;/div&gt;
        &lt;a href="&#123;&#123; route($route) &#125;&#125;" class="text-white"&gt;
            Lihat Detail &lt;i class="bi bi-arrow-right"&gt;&lt;/i&gt;
        &lt;/a&gt;
    &lt;/div&gt;
&lt;/div&gt;</code></pre>

                        <h6 class="section-title">Cara Menggunakan Component</h6>
<pre><code class="language-html">&lt;!-- Menggunakan component dengan props --&gt;
&lt;x-kartu-total
    text="TOTAL BARANG"
    :total="$jumlahBarang"
    route="barang.index"
    icon="bi-box-seam"
    color="primary" /&gt;</code></pre>
                    </div>
                </div>

                <!-- Styling CSS -->
                <div class="card card-section" id="styling">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-palette me-2"></i>7. Styling CSS</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Framework CSS yang Digunakan</h6>
                        <p>Project ini menggunakan <strong>Bootstrap 5</strong> sebagai framework CSS utama.</p>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>File CSS:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>public/bootstrap/css/bootstrap.min.css</code></li>
                                <li><code>public/bootstrap/font/bootstrap-icons.min.css</code></li>
                                <li><code>resources/css/app.css</code> (dikompile dengan Vite)</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Cara Include CSS di View</h6>
<pre><code class="language-html">&lt;!-- Bootstrap CSS --&gt;
&lt;link href="&#123;&#123; asset('bootstrap/css/bootstrap.min.css') &#125;&#125;" rel="stylesheet"&gt;
&lt;link href="&#123;&#123; asset('bootstrap/font/bootstrap-icons.min.css') &#125;&#125;" rel="stylesheet"&gt;

&lt;!-- Vite untuk CSS & JS --&gt;
@@vite(['resources/css/app.css', 'resources/js/app.js'])</code></pre>

                        <h6 class="section-title">CSS Custom dengan CSS Variables</h6>
<pre><code class="language-css">&lt;style&gt;
    :root {
        --primary-dark: #1e293b;
        --accent-orange: #f97316;
    }

    .navbar-custom {
        background-color: var(--primary-dark);
    }

    .btn-accent {
        background-color: var(--accent-orange);
        color: white;
    }
&lt;/style&gt;</code></pre>

                        <h6 class="section-title">Bootstrap Class yang Sering Digunakan</h6>
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Fungsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td><code>container</code></td><td>Wrapper dengan max-width responsif</td></tr>
                                <tr><td><code>row, col-md-6</code></td><td>Grid system</td></tr>
                                <tr><td><code>d-flex, justify-content-between</code></td><td>Flexbox utilities</td></tr>
                                <tr><td><code>btn btn-primary</code></td><td>Button styling</td></tr>
                                <tr><td><code>card, card-body</code></td><td>Card component</td></tr>
                                <tr><td><code>table, table-striped</code></td><td>Table styling</td></tr>
                                <tr><td><code>badge bg-success</code></td><td>Badge/label</td></tr>
                                <tr><td><code>alert alert-warning</code></td><td>Alert box</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Contoh View Lengkap -->
                <div class="card card-section" id="contoh-view">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-code-square me-2"></i>8. Contoh View Lengkap</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">View Katalog Produk</h6>
                        <span class="file-badge mb-2 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/katalog/index.blade.php
                        </span>

<pre><code class="language-html">&lt;!-- Filter Kategori dengan Loop --&gt;
&lt;div class="filter-sidebar"&gt;
    &lt;h6 class="fw-bold mb-3"&gt;Filter Kategori&lt;/h6&gt;

    &lt;a href="&#123;&#123; route('katalog.index') &#125;&#125;"
       class="filter-btn &#123;&#123; !request('kategori') ? 'active' : '' &#125;&#125;"&gt;
        Semua
    &lt;/a&gt;

    @@foreach($kategoris as $kategori)
        &lt;a href="&#123;&#123; route('katalog.index', ['kategori' => $kategori->id]) &#125;&#125;"
           class="filter-btn &#123;&#123; request('kategori') == $kategori->id ? 'active' : '' &#125;&#125;"&gt;
            &#123;&#123; $kategori->nama_kategori &#125;&#125;
        &lt;/a&gt;
    @@endforeach
&lt;/div&gt;</code></pre>

<pre><code class="language-html">&lt;!-- Product Grid --&gt;
&lt;div class="row g-4"&gt;
    @@forelse($barangs as $barang)
        &lt;div class="col-md-4"&gt;
            &lt;div class="product-card"&gt;
                @@if($barang->jumlah < 10)
                    &lt;span class="stock-badge"&gt;Stok Terbatas&lt;/span&gt;
                @@endif

                @@if($barang->gambar)
                    &lt;img src="&#123;&#123; asset('gambar-barang/' . $barang->gambar) &#125;&#125;" class="product-image"&gt;
                @@else
                    &lt;img src="&#123;&#123; asset('images/no-image.png') &#125;&#125;" class="product-image"&gt;
                @@endif

                &lt;div class="product-body"&gt;
                    &lt;span class="product-category"&gt;
                        &#123;&#123; $barang->kategori->nama_kategori ?? 'Uncategorized' &#125;&#125;
                    &lt;/span&gt;
                    &lt;h6&gt;&#123;&#123; $barang->nama_barang &#125;&#125;&lt;/h6&gt;
                    &lt;div class="product-price"&gt;
                        Rp &#123;&#123; number_format($barang->harga ?? 0, 0, ',', '.') &#125;&#125;
                    &lt;/div&gt;
                    &lt;div class="product-stock"&gt;Stok: &#123;&#123; $barang->jumlah &#125;&#125;&lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    @@empty
        &lt;div class="col-12 text-center py-5"&gt;
            &lt;i class="bi bi-box-seam" style="font-size: 4rem; color: #cbd5e1;"&gt;&lt;/i&gt;
            &lt;h5 class="mt-3 text-muted"&gt;Tidak ada produk ditemukan&lt;/h5&gt;
        &lt;/div&gt;
    @@endforelse
&lt;/div&gt;</code></pre>

                        <h6 class="section-title">View Keranjang Belanja</h6>
                        <span class="file-badge mb-2 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>resources/views/cart/index.blade.php
                        </span>

<pre><code class="language-html">@@if($carts->count() > 0)
    @@foreach($carts as $cart)
        &lt;div class="cart-item"&gt;
            @@if($cart->barang->gambar)
                &lt;img src="&#123;&#123; asset('gambar-barang/' . $cart->barang->gambar) &#125;&#125;"&gt;
            @@endif

            &lt;div class="cart-info"&gt;
                &lt;span class="category"&gt;
                    &#123;&#123; $cart->barang->kategori->nama_kategori ?? 'Uncategorized' &#125;&#125;
                &lt;/span&gt;
                &lt;h6&gt;&#123;&#123; $cart->barang->nama_barang &#125;&#125;&lt;/h6&gt;
                &lt;div class="price"&gt;
                    Rp &#123;&#123; number_format($cart->barang->harga, 0, ',', '.') &#125;&#125;
                &lt;/div&gt;
                &lt;div class="subtotal"&gt;
                    Subtotal: Rp &#123;&#123; number_format($cart->jumlah * $cart->barang->harga, 0, ',', '.') &#125;&#125;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    @@endforeach
@@else
    &lt;div class="empty-cart"&gt;
        &lt;i class="bi bi-cart-x"&gt;&lt;/i&gt;
        &lt;p&gt;Keranjang belanja kosong&lt;/p&gt;
    &lt;/div&gt;
@@endif</code></pre>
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
