@extends('layouts.main')

@section('title', 'Pembayaran User')

@section('content')
    <style>
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card h6 {
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .stat-card h3 {
            font-weight: 700;
            margin: 0;
        }
        .stat-card.primary h3 { color: #1e293b; }
        .stat-card.success h3 { color: #22c55e; }
        .stat-card.warning h3 { color: #f97316; }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .search-filter {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }

        .search-input {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            padding-left: 2.5rem;
        }

        .order-link {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-detail {
            color: #3b82f6;
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 500;
        }

        .modal-header-custom {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 0.75rem 0;
        }

        .info-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .info-icon.blue { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .info-icon.green { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
        .info-icon.orange { background: rgba(249, 115, 22, 0.1); color: #f97316; }
        .info-icon.purple { background: rgba(168, 85, 247, 0.1); color: #a855f7; }

        .bukti-image {
            width: 100%;
            max-height: 300px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .status-radio {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .status-radio label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
    </style>

    <p class="text-muted mb-4">Kelola transaksi pembayaran</p>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card primary">
                <h6>Total Transaksi</h6>
                <h3>Rp {{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card success">
                <h6>Pembayaran Berhasil</h6>
                <h3>{{ $pembayaranBerhasil }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card warning">
                <h6>Menunggu Konfirmasi</h6>
                <h3>{{ $menungguKonfirmasi }}</h3>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="search-filter">
        <form action="{{ route('pembayaran.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-md-8">
                <div class="position-relative">
                    <i class="bi bi-search position-absolute" style="left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                    <input type="text" name="search" class="form-control search-input" placeholder="Cari ID pesanan atau nama user..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all">Semua</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="berhasil" {{ request('status') == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                    <option value="gagal" {{ request('status') == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID PESANAN</th>
                        <th>USER</th>
                        <th>JUMLAH</th>
                        <th>METODE</th>
                        <th>STATUS</th>
                        <th>TANGGAL & WAKTU</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $p)
                    <tr>
                        <td><span class="order-link">{{ $p->order_id }}</span></td>
                        <td>{{ $p->nama_lengkap }}</td>
                        <td>Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                        <td>
                            <i class="bi bi-credit-card me-1"></i>
                            {{ $p->metode_pembayaran_label }}
                        </td>
                        <td>{!! $p->status_badge !!}</td>
                        <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <button class="btn-detail" onclick="showDetail({{ $p->id }})">
                                <i class="bi bi-eye me-1"></i> Detail
                            </button>
                            @if($p->status != 'pending')
                            <form action="{{ route('pembayaran.destroy', $p->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm ms-2">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Belum ada transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pembayarans->hasPages())
        <div class="p-3 border-top">
            {{ $pembayarans->links() }}
        </div>
        @endif
    </div>

    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Detail Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Header -->
                    <div class="modal-header-custom d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">ID Pesanan</small>
                            <h5 class="fw-bold text-primary mb-0" id="modalOrderId"></h5>
                        </div>
                        <div class="text-end">
                            <small class="text-muted">Total Pembayaran</small>
                            <h5 class="fw-bold mb-0" id="modalTotal"></h5>
                        </div>
                    </div>

                    <!-- Identitas Pembeli -->
                    <h6 class="fw-bold mb-3">Identitas Pembeli</h6>
                    <div class="info-card">
                        <div class="info-item">
                            <div class="info-icon blue"><i class="bi bi-person"></i></div>
                            <div>
                                <small class="text-muted">Nama Lengkap</small>
                                <div class="fw-semibold" id="modalNama"></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon purple"><i class="bi bi-envelope"></i></div>
                            <div>
                                <small class="text-muted">Email</small>
                                <div class="fw-semibold" id="modalEmail"></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon green"><i class="bi bi-telephone"></i></div>
                            <div>
                                <small class="text-muted">Nomor Telepon</small>
                                <div class="fw-semibold" id="modalTelepon"></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-icon orange"><i class="bi bi-geo-alt"></i></div>
                            <div>
                                <small class="text-muted">Alamat</small>
                                <div class="fw-semibold" id="modalAlamat"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pembayaran -->
                    <h6 class="fw-bold mb-3">Informasi Pembayaran</h6>
                    <div class="info-card">
                        <div class="row">
                            <div class="col-6 mb-2">
                                <small class="text-muted">Metode Pembayaran</small>
                                <div class="fw-semibold text-primary" id="modalMetode"></div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Bank</small>
                                <div class="fw-semibold" id="modalBank"></div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Tanggal & Waktu</small>
                                <div class="fw-semibold" id="modalTanggal"></div>
                            </div>
                            <div class="col-6 mb-2">
                                <small class="text-muted">Status Saat Ini</small>
                                <div id="modalStatusCurrent"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Bukti Pembayaran -->
                    <h6 class="fw-bold mb-3 text-primary">Bukti Pembayaran</h6>
                    <div id="buktiContainer" class="mb-4">
                        <img id="modalBukti" src="" alt="Bukti Pembayaran" class="bukti-image">
                    </div>
                    <div id="noBukti" class="text-center py-4 text-muted" style="display: none;">
                        <i class="bi bi-image" style="font-size: 3rem;"></i>
                        <p class="mb-0">Belum ada bukti pembayaran</p>
                    </div>

                    <!-- Ubah Status -->
                    <h6 class="fw-bold mb-3">Ubah Status Pembayaran</h6>
                    <form id="statusForm" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="status-radio mb-4">
                            <label>
                                <input type="radio" name="status" value="pending" class="form-check-input">
                                <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>
                            </label>
                            <label>
                                <input type="radio" name="status" value="berhasil" class="form-check-input">
                                <span class="badge bg-success"><i class="bi bi-check me-1"></i>Berhasil</span>
                            </label>
                            <label>
                                <input type="radio" name="status" value="gagal" class="form-check-input">
                                <span class="badge bg-danger"><i class="bi bi-x me-1"></i>Gagal</span>
                            </label>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                Simpan Perubahan
                            </button>
                            <button type="button" class="btn btn-secondary flex-grow-1" data-bs-dismiss="modal">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function showDetail(id) {
            fetch(`/pembayaran/${id}`)
                .then(res => res.json())
                .then(data => {
                    document.getElementById('modalOrderId').textContent = data.order_id;
                    document.getElementById('modalTotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.total_amount);
                    document.getElementById('modalNama').textContent = data.nama_lengkap;
                    document.getElementById('modalEmail').textContent = data.email;
                    document.getElementById('modalTelepon').textContent = data.telepon;
                    document.getElementById('modalAlamat').textContent = data.alamat;

                    const metodeLabels = {
                        'transfer_bca': 'Transfer Bank BCA',
                        'transfer_bni': 'Transfer Bank BNI',
                        'transfer_mandiri': 'Transfer Bank Mandiri',
                        'transfer_bri': 'Transfer Bank BRI'
                    };
                    document.getElementById('modalMetode').textContent = metodeLabels[data.metode_pembayaran] || data.metode_pembayaran;
                    document.getElementById('modalBank').textContent = data.bank_tujuan || '-';
                    document.getElementById('modalTanggal').textContent = new Date(data.created_at).toLocaleString('id-ID');

                    // Status
                    const statusBadges = {
                        'pending': '<span class="badge bg-warning text-dark">Pending</span>',
                        'berhasil': '<span class="badge bg-success">Berhasil</span>',
                        'gagal': '<span class="badge bg-danger">Gagal</span>'
                    };
                    document.getElementById('modalStatusCurrent').innerHTML = statusBadges[data.status] || data.status;

                    // Set radio
                    document.querySelectorAll('input[name="status"]').forEach(radio => {
                        radio.checked = radio.value === data.status;
                    });

                    // Bukti
                    if (data.bukti_pembayaran) {
                        document.getElementById('buktiContainer').style.display = 'block';
                        document.getElementById('noBukti').style.display = 'none';
                        document.getElementById('modalBukti').src = '/storage/bukti-pembayaran/' + data.bukti_pembayaran;
                    } else {
                        document.getElementById('buktiContainer').style.display = 'none';
                        document.getElementById('noBukti').style.display = 'block';
                    }

                    // Form action
                    document.getElementById('statusForm').action = `/pembayaran/${id}/status`;

                    new bootstrap.Modal(document.getElementById('detailModal')).show();
                });
        }
    </script>
    @endpush
@endsection
