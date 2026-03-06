<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Controllers - Project Laravel</title>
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
        .method-card {
            background-color: #f8fafc;
            border-left: 3px solid #3b82f6;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 0 8px 8px 0;
        }
        .method-name {
            font-family: monospace;
            font-weight: 600;
            color: #1e293b;
        }
        .http-badge {
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: 600;
        }
        .bg-get { background-color: #22c55e; color: white; }
        .bg-post { background-color: #eab308; color: black; }
        .bg-put { background-color: #3b82f6; color: white; }
        .bg-delete { background-color: #ef4444; color: white; }
        .logic-box {
            background-color: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            padding: 12px;
            margin: 10px 0;
        }
        .logic-box strong {
            color: #92400e;
        }
        .table th {
            background-color: #f8fafc;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .table td {
            font-size: 0.875rem;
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
                <i class="bi bi-gear me-3"></i>Dokumentasi Controllers
            </h1>
            <p class="lead opacity-75 mb-0">Penjelasan lengkap tentang Controllers, kode, dan logic yang digunakan</p>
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
                                <a class="nav-link" href="#konsep">Konsep Controller</a>
                                <a class="nav-link" href="#kategori">KategoriController</a>
                                <a class="nav-link" href="#barang">BarangController</a>
                                <a class="nav-link" href="#cart">CartController</a>
                                <a class="nav-link" href="#checkout">CheckoutController</a>
                                <a class="nav-link" href="#dashboard">DashboardController</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Konsep Controller -->
                <div class="card card-section" id="konsep">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Konsep Dasar Controller</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="section-title">Apa itu Controller?</h6>
                        <p>Controller adalah kelas yang bertugas menangani request dari user, memproses data, dan mengembalikan response (biasanya berupa view atau JSON).</p>

                        <h6 class="section-title">Logic Penting yang Sering Digunakan</h6>

                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>Logic/Function</th>
                                    <th>Kegunaan</th>
                                    <th>Contoh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>compact()</code></td>
                                    <td>Mengirim variabel ke view</td>
                                    <td><code>compact('barangs', 'kategoris')</code></td>
                                </tr>
                                <tr>
                                    <td><code>with()</code></td>
                                    <td>Eager loading relasi</td>
                                    <td><code>Barang::with(['kategori'])</code></td>
                                </tr>
                                <tr>
                                    <td><code>when()</code></td>
                                    <td>Query conditional</td>
                                    <td><code>->when($search, fn($q) => ...)</code></td>
                                </tr>
                                <tr>
                                    <td><code>validate()</code></td>
                                    <td>Validasi input request</td>
                                    <td><code>$request->validate([...])</code></td>
                                </tr>
                                <tr>
                                    <td><code>paginate()</code></td>
                                    <td>Pagination data</td>
                                    <td><code>->paginate(10)</code></td>
                                </tr>
                                <tr>
                                    <td><code>redirect()</code></td>
                                    <td>Redirect ke halaman lain</td>
                                    <td><code>redirect()->route('barang.index')</code></td>
                                </tr>
                                <tr>
                                    <td><code>->with()</code></td>
                                    <td>Flash message</td>
                                    <td><code>->with('success', 'Berhasil')</code></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- KategoriController -->
                <div class="card card-section" id="kategori">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-tags me-2"></i>1. KategoriController</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>app/Http/Controllers/KategoriController.php
                        </span>

                        <h6 class="section-title">Method: index()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">index(Request $request)</span>
                            <p class="mt-2 mb-0 small">Menampilkan daftar kategori dengan fitur pencarian dan pagination.</p>
                        </div>

<pre><code class="language-php">public function index(Request $request)
{
    // Ambil parameter search dari request (jika ada)
    $search = $request->search ? $request->search : null;

    // Query kategori dengan fitur pencarian
    $kategoris = Kategori::when($search, function ($query, $search) {
            // Jika $search ada nilainya, jalankan filter
            $query->where('nama_kategori', 'like', '%' . $search . '%');
        })
        ->latest()              // Urutkan dari yang terbaru
        ->paginate()            // Pagination otomatis
        ->withQueryString();    // Pertahankan query string saat pindah halaman

    // Kirim data ke view menggunakan compact()
    return view('kategori.index', compact('kategoris'));
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>when($search, ...)</code> - Query hanya dijalankan jika $search memiliki nilai (tidak null/kosong)</li>
                                <li><code>compact('kategoris')</code> - Membuat array ['kategoris' => $kategoris] untuk dikirim ke view</li>
                                <li><code>withQueryString()</code> - Mempertahankan parameter URL saat klik pagination</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: create()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">create()</span>
                            <p class="mt-2 mb-0 small">Menampilkan form untuk membuat kategori baru.</p>
                        </div>

<pre><code class="language-php">public function create()
{
    // Buat instance kosong untuk form binding
    $kategori = new Kategori();

    return view('kategori.create', compact('kategori'));
}</code></pre>

                        <h6 class="section-title">Method: store()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-post">POST</span>
                            <span class="method-name ms-2">store(Request $request)</span>
                            <p class="mt-2 mb-0 small">Menyimpan kategori baru ke database.</p>
                        </div>

<pre><code class="language-php">public function store(Request $request)
{
    // Validasi input dari form
    $validated = $request->validate([
        'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
    ]);

    // Buat data kategori baru
    Kategori::create($validated);

    // Redirect dengan flash message sukses
    return redirect()->route('kategori.index')
        ->with('success', 'Kategori baru berhasil ditambahkan.');
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$request->validate()</code> - Validasi otomatis, jika gagal akan redirect kembali dengan error</li>
                                <li><code>unique:kategoris,nama_kategori</code> - Pastikan nama_kategori tidak duplikat di tabel kategoris</li>
                                <li><code>->with('success', ...)</code> - Mengirim flash message untuk ditampilkan di view</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: destroy()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-delete">DELETE</span>
                            <span class="method-name ms-2">destroy(Kategori $kategori)</span>
                            <p class="mt-2 mb-0 small">Menghapus kategori dengan pengecekan relasi.</p>
                        </div>

<pre><code class="language-php">public function destroy(Kategori $kategori)
{
    // Cek apakah kategori masih memiliki barang
    if ($kategori->barang()->exists()) {
        return redirect()->route('kategori.index')
            ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang.');
    }

    // Jika tidak ada relasi, hapus kategori
    $kategori->delete();

    return redirect()->route('kategori.index')
        ->with('success', 'Kategori berhasil dihapus.');
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>Kategori $kategori</code> - Route Model Binding, Laravel otomatis ambil data berdasarkan ID di URL</li>
                                <li><code>$kategori->barang()->exists()</code> - Cek apakah ada barang yang menggunakan kategori ini</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- BarangController -->
                <div class="card card-section" id="barang">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>2. BarangController</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>app/Http/Controllers/BarangController.php
                        </span>

                        <h6 class="section-title">Middleware (Permission)</h6>
<pre><code class="language-php">public static function middleware()
{
    return [
        // Semua method kecuali destroy membutuhkan permission 'manage barang'
        new Middleware('permission:manage barang', except: ['destroy']),
        // Hanya method destroy yang membutuhkan permission 'delete barang'
        new Middleware('permission:delete barang', only: ['destroy']),
    ];
}</code></pre>

                        <h6 class="section-title">Method: index()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">index(Request $request)</span>
                            <p class="mt-2 mb-0 small">Menampilkan daftar barang dengan relasi dan pencarian.</p>
                        </div>

<pre><code class="language-php">public function index(Request $request)
{
    $search = $request->search;

    $barangs = Barang::with(['kategori', 'lokasi'])  // Eager loading relasi
        ->when($search, function ($query, $search) {
            // Pencarian di nama_barang ATAU kode_barang
            $query->where('nama_barang', 'like', '%' . $search . '%')
                ->orWhere('kode_barang', 'like', '%' . $search . '%');
        })
        ->latest()
        ->paginate()
        ->withQueryString();

    return view('barang.index', compact('barangs'));
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>with(['kategori', 'lokasi'])</code> - Eager Loading: mengambil data relasi sekaligus untuk menghindari N+1 query problem</li>
                                <li><code>orWhere()</code> - Pencarian bisa match di nama_barang ATAU kode_barang</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: create()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">create()</span>
                            <p class="mt-2 mb-0 small">Menampilkan form dengan data dropdown kategori dan lokasi.</p>
                        </div>

<pre><code class="language-php">public function create()
{
    // Ambil semua data untuk dropdown
    $kategoris = Kategori::all();
    $lokasis = Lokasi::all();

    // Instance kosong untuk form binding
    $barang = new Barang();

    // Kirim 3 variabel sekaligus ke view
    return view('barang.create', compact('barang', 'kategoris', 'lokasis'));
}</code></pre>

                        <h6 class="section-title">Method: store()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-post">POST</span>
                            <span class="method-name ms-2">store(Request $request)</span>
                            <p class="mt-2 mb-0 small">Menyimpan barang baru dengan upload gambar.</p>
                        </div>

<pre><code class="language-php">public function store(Request $request)
{
    $validated = $request->validate([
        'kode_barang'       => 'required|string|max:50|unique:barangs,kode_barang',
        'nama_barang'       => 'required|string|max:150',
        'kategori_id'       => 'required|exists:kategoris,id',  // Harus ada di tabel kategoris
        'lokasi_id'         => 'required|exists:lokasis,id',    // Harus ada di tabel lokasis
        'jumlah'            => 'required|integer|min:0',
        'satuan'            => 'required|string|max:20',
        'tanggal_pengadaan' => 'required|date',
        'sumber_dana'       => 'required|in:anggaran_pemerintah,swadaya,donatur',
        'gambar'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Jika ada file gambar diupload
    if ($request->hasFile('gambar')) {
        // Simpan ke disk 'gambar-barang' dan ambil nama filenya
        $validated['gambar'] = $request->file('gambar')->store(null, 'gambar-barang');
    }

    // Buat barang baru
    Barang::create($validated);

    return redirect()->route('barang.index')
        ->with('success', 'Data barang berhasil ditambahkan.');
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>exists:kategoris,id</code> - Validasi bahwa ID yang dikirim benar-benar ada di tabel kategoris</li>
                                <li><code>in:anggaran_pemerintah,swadaya,donatur</code> - Nilai harus salah satu dari opsi yang ditentukan</li>
                                <li><code>$request->hasFile('gambar')</code> - Cek apakah ada file yang diupload</li>
                                <li><code>->store(null, 'gambar-barang')</code> - Simpan file ke disk 'gambar-barang' dengan nama acak</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: update()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-put">PUT</span>
                            <span class="method-name ms-2">update(Request $request, Barang $barang)</span>
                            <p class="mt-2 mb-0 small">Update barang dengan pengelolaan gambar lama.</p>
                        </div>

<pre><code class="language-php">public function update(Request $request, Barang $barang)
{
    $validated = $request->validate([
        // Unique dengan pengecualian untuk ID yang sedang diedit
        'kode_barang' => 'required|string|max:50|unique:barangs,kode_barang,' . $barang->id,
        // ... validasi lainnya
    ]);

    // Jika ada file gambar baru diupload
    if ($request->hasFile('gambar')) {
        // Hapus gambar lama dari storage
        if ($barang->gambar) {
            Storage::disk('gambar-barang')->delete($barang->gambar);
        }

        // Simpan gambar baru
        $validated['gambar'] = $request->file('gambar')->store(null, 'gambar-barang');
    }

    // Update data barang
    $barang->update($validated);

    return redirect()->route('barang.index')
        ->with('success', 'Data barang berhasil diperbarui.');
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>unique:barangs,kode_barang,' . $barang->id</code> - Abaikan ID saat ini dari pengecekan unique</li>
                                <li><code>Storage::disk('gambar-barang')->delete()</code> - Hapus file dari storage disk tertentu</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: cetakLaporan()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">cetakLaporan()</span>
                            <p class="mt-2 mb-0 small">Generate laporan PDF menggunakan DomPDF.</p>
                        </div>

<pre><code class="language-php">public function cetakLaporan()
{
    $barangs = Barang::with(['kategori', 'lokasi'])->get();

    $data = [
        'title'   => 'Laporan Data Barang Inventaris',
        'date'    => date('d F Y'),
        'barangs' => $barangs
    ];

    // Load view dan generate PDF
    $pdf = Pdf::loadView('barang.laporan', $data);

    // Stream langsung ke browser (tidak download)
    return $pdf->stream('laporan-inventaris-barang.pdf');
}</code></pre>
                    </div>
                </div>

                <!-- CartController -->
                <div class="card card-section" id="cart">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-cart me-2"></i>3. CartController</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>app/Http/Controllers/CartController.php
                        </span>

                        <h6 class="section-title">Method: index()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">index()</span>
                            <p class="mt-2 mb-0 small">Menampilkan keranjang belanja user.</p>
                        </div>

<pre><code class="language-php">public function index()
{
    // Ambil cart milik user yang sedang login
    $carts = Cart::with('barang.kategori')
        ->where('user_id', Auth::id())
        ->get();

    // Hitung subtotal dengan Collection method
    $subtotal = $carts->sum(function($cart) {
        return $cart->quantity * ($cart->barang->harga ?? 0);
    });

    return view('cart.index', compact('carts', 'subtotal'));
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>Auth::id()</code> - Mengambil ID user yang sedang login</li>
                                <li><code>$carts->sum(function...)</code> - Collection method untuk menjumlahkan nilai dengan custom logic</li>
                                <li><code>$cart->barang->harga ?? 0</code> - Null coalescing: jika harga null, gunakan 0</li>
                            </ul>
                        </div>

                        <h6 class="section-title">Method: store()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-post">POST</span>
                            <span class="method-name ms-2">store(Request $request)</span>
                            <p class="mt-2 mb-0 small">Menambahkan barang ke keranjang (AJAX).</p>
                        </div>

<pre><code class="language-php">public function store(Request $request)
{
    $request->validate([
        'barang_id' => 'required|exists:barangs,id',
        'quantity'  => 'nullable|integer|min:1'
    ]);

    // Cek apakah barang sudah ada di cart user
    $cart = Cart::where('user_id', Auth::id())
                ->where('barang_id', $request->barang_id)
                ->first();

    if ($cart) {
        // Jika sudah ada, tambah quantity
        $cart->increment('quantity', $request->quantity ?? 1);
    } else {
        // Jika belum ada, buat cart baru
        Cart::create([
            'user_id'   => Auth::id(),
            'barang_id' => $request->barang_id,
            'quantity'  => $request->quantity ?? 1
        ]);
    }

    // Return JSON response untuk AJAX
    return response()->json([
        'success'    => true,
        'message'    => 'Berhasil ditambahkan ke keranjang',
        'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
    ]);
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$cart->increment('quantity', 1)</code> - Menambah nilai kolom secara atomik di database</li>
                                <li><code>response()->json()</code> - Mengembalikan response dalam format JSON untuk AJAX</li>
                                <li><code>$request->quantity ?? 1</code> - Default quantity adalah 1 jika tidak diisi</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- CheckoutController -->
                <div class="card card-section" id="checkout">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bag-check me-2"></i>4. CheckoutController</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>app/Http/Controllers/CheckoutController.php
                        </span>

                        <h6 class="section-title">Method: store()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-post">POST</span>
                            <span class="method-name ms-2">store(Request $request)</span>
                            <p class="mt-2 mb-0 small">Memproses checkout dan membuat order.</p>
                        </div>

<pre><code class="language-php">public function store(Request $request)
{
    $request->validate([
        'nama_lengkap'       => 'required|string|max:255',
        'email'              => 'required|email',
        'telepon'            => 'required|string|max:20',
        'alamat'             => 'required|string',
        'metode_pembayaran'  => 'required|in:transfer_bca,transfer_bni,transfer_mandiri,transfer_bri',
    ]);

    $carts = Cart::with('barang')->where('user_id', Auth::id())->get();

    if ($carts->isEmpty()) {
        return redirect()->route('katalog.index')->with('error', 'Keranjang kosong');
    }

    // Transform cart ke format items menggunakan map()
    $items = $carts->map(function ($cart) {
        return [
            'barang_id' => $cart->barang_id,
            'kode'      => $cart->barang->kode_barang,
            'nama'      => $cart->barang->nama_barang,
            'quantity'  => $cart->quantity,
            'harga'     => $cart->barang->harga,
            'subtotal'  => $cart->quantity * $cart->barang->harga,
            'gambar'    => $cart->barang->gambar,
        ];
    })->toArray();

    $totalAmount = collect($items)->sum('subtotal');

    // Mapping metode pembayaran ke nomor rekening
    $bankMap = [
        'transfer_bca'     => env('BANK_BCA_REKENING', '1234567890'),
        'transfer_bni'     => env('BANK_BNI_REKENING', '0987654321'),
        'transfer_mandiri' => env('BANK_MANDIRI_REKENING', '1357924680'),
        'transfer_bri'     => env('BANK_BRI_REKENING', '2468013579'),
    ];

    // Buat data pembayaran
    $pembayaran = Pembayaran::create([
        'order_id'          => Pembayaran::generateOrderId(),
        'user_id'           => Auth::id(),
        'nama_lengkap'      => $request->nama_lengkap,
        'total_amount'      => $totalAmount,
        'metode_pembayaran' => $request->metode_pembayaran,
        'bank_tujuan'       => $bankMap[$request->metode_pembayaran] ?? null,
        'items'             => $items,  // Disimpan sebagai JSON
        // ... field lainnya
    ]);

    // Kosongkan keranjang setelah checkout
    Cart::where('user_id', Auth::id())->delete();

    return redirect()->route('checkout.confirm', $pembayaran);
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>$carts->map()</code> - Collection method untuk mengubah setiap item ke format baru</li>
                                <li><code>collect($items)->sum('subtotal')</code> - Hitung total dari array menggunakan Collection</li>
                                <li><code>env('BANK_BCA_REKENING')</code> - Mengambil nilai dari file .env</li>
                                <li><code>Pembayaran::generateOrderId()</code> - Memanggil static method di model untuk generate order ID unik</li>
                                <li><code>'items' => $items</code> - Array otomatis di-cast ke JSON oleh Eloquent (jika model punya cast)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- DashboardController -->
                <div class="card card-section" id="dashboard">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>5. DashboardController</h5>
                    </div>
                    <div class="card-body">
                        <span class="file-badge mb-3 d-inline-block">
                            <i class="bi bi-file-code me-1"></i>app/Http/Controllers/DashboardController.php
                        </span>

                        <h6 class="section-title">Method: index()</h6>
                        <div class="method-card">
                            <span class="http-badge bg-get">GET</span>
                            <span class="method-name ms-2">index()</span>
                            <p class="mt-2 mb-0 small">Menampilkan dashboard dengan statistik dan data terbaru.</p>
                        </div>

<pre><code class="language-php">public function index()
{
    // Hitung jumlah total dari setiap entitas
    $jumlahBarang   = Barang::count();
    $jumlahKategori = Kategori::count();
    $jumlahLokasi   = Lokasi::count();
    $jumlahUser     = User::count();

    // Ambil 5 barang terbaru dengan relasi
    $barangTerbaru = Barang::with(['kategori', 'lokasi'])
        ->latest()      // Urutkan dari yang terbaru (berdasarkan created_at)
        ->take(5)       // Ambil 5 data saja
        ->get();

    // Kirim semua variabel ke view menggunakan compact()
    return view('dashboard', compact(
        'jumlahBarang',
        'jumlahKategori',
        'jumlahLokasi',
        'jumlahUser',
        'barangTerbaru'
    ));
}</code></pre>

                        <div class="logic-box">
                            <strong><i class="bi bi-info-circle me-1"></i> Penjelasan Logic:</strong>
                            <ul class="mb-0 mt-2 small">
                                <li><code>Model::count()</code> - Query untuk menghitung jumlah total record di tabel</li>
                                <li><code>latest()</code> - Shortcut untuk <code>orderBy('created_at', 'desc')</code></li>
                                <li><code>take(5)</code> - Limit hasil query menjadi 5 record</li>
                                <li><code>compact('var1', 'var2', ...)</code> - Membuat array associative dari nama variabel</li>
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
