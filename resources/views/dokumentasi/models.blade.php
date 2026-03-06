<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Models - Project Laravel</title>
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
        .relation-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .trait-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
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
                <i class="bi bi-diagram-3 me-3"></i>Dokumentasi Models
            </h1>
            <p class="lead opacity-75">Penjelasan lengkap tentang Eloquent Models, relasi, dan properti pada project ini</p>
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
                                <a class="nav-link" href="#user">Model User</a>
                                <a class="nav-link" href="#kategori">Model Kategori</a>
                                <a class="nav-link" href="#lokasi">Model Lokasi</a>
                                <a class="nav-link" href="#barang">Model Barang</a>
                                <a class="nav-link" href="#cart">Model Cart</a>
                                <a class="nav-link" href="#pembayaran">Model Pembayaran</a>
                                <a class="nav-link" href="#relasi">Diagram Relasi</a>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Model User -->
                <div class="card card-section" id="user">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-person me-2"></i>1. Model User</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/User.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>User</code> adalah model bawaan Laravel yang digunakan untuk mengelola data pengguna aplikasi. Model ini extends dari <code>Authenticatable</code> yang merupakan class khusus untuk autentikasi user.</p>

                        <h5 class="section-title">Traits yang Digunakan</h5>
                        <div class="mb-4">
                            <span class="trait-badge"><i class="bi bi-puzzle me-1"></i>HasFactory</span>
                            <span class="trait-badge"><i class="bi bi-bell me-1"></i>Notifiable</span>
                            <span class="trait-badge"><i class="bi bi-shield-check me-1"></i>HasRoles</span>
                        </div>
                        <ul>
                            <li><strong>HasFactory:</strong> Trait untuk menggunakan factory dalam pembuatan data dummy/testing.</li>
                            <li><strong>Notifiable:</strong> Trait untuk memberikan kemampuan notifikasi kepada user.</li>
                            <li><strong>HasRoles:</strong> Trait dari package Spatie Permission untuk Role & Permission.</li>
                        </ul>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$fillable</code></td>
                                    <td><code>['name', 'email', 'password']</code></td>
                                    <td>Kolom yang boleh diisi mass assignment</td>
                                </tr>
                                <tr>
                                    <td><code>$hidden</code></td>
                                    <td><code>['password', 'remember_token']</code></td>
                                    <td>Kolom yang disembunyikan saat serialisasi</td>
                                </tr>
                                <tr>
                                    <td><code>casts()</code></td>
                                    <td><code>email_verified_at → datetime, password → hashed</code></td>
                                    <td>Casting tipe data</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}</code></pre>
                    </div>
                </div>

                <!-- Model Kategori -->
                <div class="card card-section" id="kategori">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-tags me-2"></i>2. Model Kategori</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/Kategori.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>Kategori</code> digunakan untuk mengelola data kategori barang.</p>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$fillable</code></td>
                                    <td><code>['nama_kategori']</code></td>
                                    <td>Kolom yang boleh diisi mass assignment</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Relasi</h5>
                        <div class="alert alert-success">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>barang(): HasMany</strong> - Relasi One to Many dengan model Barang. Satu kategori memiliki banyak barang.
                        </div>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class Kategori extends Model
{
    protected $fillable = ['nama_kategori'];

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'kategori_id');
    }
}</code></pre>
                    </div>
                </div>

                <!-- Model Lokasi -->
                <div class="card card-section" id="lokasi">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-geo-alt me-2"></i>3. Model Lokasi</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/Lokasi.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>Lokasi</code> digunakan untuk mengelola data lokasi penyimpanan barang.</p>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$fillable</code></td>
                                    <td><code>['nama_lokasi']</code></td>
                                    <td>Kolom yang boleh diisi mass assignment</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Relasi</h5>
                        <div class="alert alert-success">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>barang(): HasMany</strong> - Relasi One to Many dengan model Barang. Satu lokasi memiliki banyak barang.
                        </div>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class Lokasi extends Model
{
    protected $fillable = ['nama_lokasi'];

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'lokasi_id');
    }
}</code></pre>
                    </div>
                </div>

                <!-- Model Barang -->
                <div class="card card-section" id="barang">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i>4. Model Barang</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/Barang.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>Barang</code> adalah model inti yang mengelola data barang/inventaris.</p>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$guarded</code></td>
                                    <td><code>['id']</code></td>
                                    <td>Semua kolom boleh diisi kecuali id</td>
                                </tr>
                                <tr>
                                    <td><code>$casts</code></td>
                                    <td><code>['tanggal_pengadaan' => 'date']</code></td>
                                    <td>Casting tanggal_pengadaan ke format date</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Relasi</h5>
                        <div class="alert alert-info mb-2">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>kategori(): BelongsTo</strong> - Relasi Many to One dengan model Kategori. Banyak barang dimiliki satu kategori.
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>lokasi(): BelongsTo</strong> - Relasi Many to One dengan model Lokasi. Banyak barang berada di satu lokasi.
                        </div>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class Barang extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}</code></pre>
                    </div>
                </div>

                <!-- Model Cart -->
                <div class="card card-section" id="cart">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-cart me-2"></i>5. Model Cart</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/Cart.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>Cart</code> digunakan untuk mengelola data keranjang belanja user.</p>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$fillable</code></td>
                                    <td><code>['user_id', 'barang_id', 'quantity']</code></td>
                                    <td>Kolom yang boleh diisi mass assignment</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Relasi</h5>
                        <div class="alert alert-info mb-2">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>user(): BelongsTo</strong> - Relasi Many to One dengan model User. Banyak cart dimiliki satu user.
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>barang(): BelongsTo</strong> - Relasi Many to One dengan model Barang. Cart berisi satu barang.
                        </div>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class Cart extends Model
{
    protected $fillable = ['user_id', 'barang_id', 'quantity'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}</code></pre>
                    </div>
                </div>

                <!-- Model Pembayaran -->
                <div class="card card-section" id="pembayaran">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-credit-card me-2"></i>6. Model Pembayaran</h4>
                    </div>
                    <div class="card-body">
                        <p class="file-badge mb-3">
                            <i class="bi bi-file-code me-2"></i>app/Models/Pembayaran.php
                        </p>

                        <h5 class="section-title">Penjelasan</h5>
                        <p>Model <code>Pembayaran</code> digunakan untuk mengelola data transaksi pembayaran dan pemesanan.</p>

                        <h5 class="section-title">Properti</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Properti</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>$fillable</code></td>
                                    <td><code>['order_id', 'user_id', 'nama_lengkap', ...]</code></td>
                                    <td>Semua kolom transaksi</td>
                                </tr>
                                <tr>
                                    <td><code>$casts</code></td>
                                    <td><code>['items' => 'array', 'total_amount' => 'decimal:2']</code></td>
                                    <td>Casting items ke array, total ke decimal</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Relasi</h5>
                        <div class="alert alert-info">
                            <i class="bi bi-diagram-3 me-2"></i>
                            <strong>user(): BelongsTo</strong> - Relasi Many to One dengan model User.
                        </div>

                        <h5 class="section-title">Method Khusus</h5>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Method</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>generateOrderId()</code></td>
                                    <td>Static method untuk generate ID order otomatis (ORD-001, ORD-002, dst)</td>
                                </tr>
                                <tr>
                                    <td><code>getStatusBadgeAttribute()</code></td>
                                    <td>Accessor untuk menampilkan badge HTML status pembayaran</td>
                                </tr>
                                <tr>
                                    <td><code>getStatusPengirimanBadgeAttribute()</code></td>
                                    <td>Accessor untuk menampilkan badge HTML status pengiriman</td>
                                </tr>
                                <tr>
                                    <td><code>getMetodePembayaranLabelAttribute()</code></td>
                                    <td>Accessor untuk format metode pembayaran yang readable</td>
                                </tr>
                            </tbody>
                        </table>

                        <h5 class="section-title">Contoh Kode</h5>
                        <pre><code class="language-php">class Pembayaran extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'nama_lengkap', 'email', 'telepon', 'alamat',
        'total_amount', 'metode_pembayaran', 'bank_tujuan', 'status',
        'status_pengiriman', 'bukti_pembayaran', 'items', 'catatan',
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateOrderId(): string
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? ((int) substr($lastOrder->order_id, 4)) + 1 : 1;
        return 'ORD-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}</code></pre>
                    </div>
                </div>

                <!-- Diagram Relasi -->
                <div class="card card-section" id="relasi">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="bi bi-share me-2"></i>Diagram Relasi Antar Model</h4>
                    </div>
                    <div class="card-body">
                        <div class="relation-box">
                            <pre class="bg-dark text-light p-4 rounded" style="font-family: monospace; font-size: 0.9rem;">
┌─────────────┐          ┌─────────────┐
│    User     │──────────│    Cart     │
│             │  1    *  │             │
└─────────────┘          └──────┬──────┘
       │                        │
       │ 1                      │ *
       │                        │
       ▼ *                      ▼ 1
┌─────────────┐          ┌─────────────┐
│ Pembayaran  │          │   Barang    │
│             │          │             │
└─────────────┘          └──────┬──────┘
                                │
                    ┌───────────┼───────────┐
                    │ *         │         * │
                    ▼ 1         ▼ 1         │
             ┌──────────┐ ┌──────────┐      │
             │ Kategori │ │  Lokasi  │      │
             │          │ │          │      │
             └──────────┘ └──────────┘      │
                                            │

KETERANGAN:
─────────────────────────────────────────────────
User (1)     ────→  (Many) Cart
User (1)     ────→  (Many) Pembayaran
Kategori (1) ────→  (Many) Barang
Lokasi (1)   ────→  (Many) Barang
Cart (Many)  ────→  (1) Barang
                            </pre>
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
