@extends('layouts.main')

@section('title', 'Pelacakan Pesanan')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1" style="color: #1e293b;">Pelacakan Pesanan</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pelacakan Pesanan</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="background: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Pesanan</h6>
                            <h3 class="text-dark mb-0">{{ number_format($totalPesanan) }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(249, 115, 22, 0.2);">
                            <i class="bi bi-bag-fill fa-lg" style="color: #f97316;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="background: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Dikemas</h6>
                            <h3 class="text-warning mb-0">{{ number_format($menunggu) }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(234, 179, 8, 0.2);">
                            <i class="bi bi-clock fa-lg text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="background: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Sedang Dikirim</h6>
                            <h3 class="text-info mb-0">{{ number_format($dikemas + $dikirim) }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(59, 130, 246, 0.2);">
                            <i class="bi bi-truck fa-lg text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100" style="background: white;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Selesai</h6>
                            <h3 class="text-success mb-0">{{ number_format($diterima) }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: rgba(34, 197, 94, 0.2);">
                            <i class="bi bi-check-circle fa-lg text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4" style="background: white;">
        <div class="card-body">
            <form method="GET" action="{{ route('pelacakan.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-muted small">Status Pengiriman</label>
                    <select name="status_pengiriman" class="form-select">
                        <option value="all">Semua Status</option>
                        <option value="pending" {{ request('status_pengiriman') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikemas" {{ request('status_pengiriman') == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                        <option value="dikirim" {{ request('status_pengiriman') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="diterima" {{ request('status_pengiriman') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small">Cari</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari order ID atau nama..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn w-100" style="background: #f97316; color: white;">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Pesanan Table -->
    <div class="card border-0 shadow-sm" style="background: white;">
        <div class="card-header py-3" style="background: white; border-bottom: 1px solid #e2e8f0;">
            <h5 class="mb-0 text-dark"><i class="bi bi-truck me-2" style="color: #f97316;"></i>Daftar Pesanan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th class="text-muted py-3 ps-4">Order ID</th>
                            <th class="text-muted py-3">Pelanggan</th>
                            <th class="text-muted py-3">Alamat</th>
                            <th class="text-muted py-3">Total</th>
                            <th class="text-muted py-3">Status</th>
                            <th class="text-muted py-3">Tanggal</th>
                            <th class="text-muted py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanans as $pesanan)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td class="py-3 ps-4">
                                <span class="badge" style="background: #f97316; color: white;">
                                    {{ $pesanan->order_id }}
                                </span>
                            </td>
                            <td class="py-3">
                                <div class="text-dark fw-semibold">{{ $pesanan->nama_lengkap }}</div>
                                <small class="text-muted">{{ $pesanan->telepon }}</small>
                            </td>
                            <td class="py-3">
                                <span class="text-dark" style="max-width: 200px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ Str::limit($pesanan->alamat, 30) }}
                                </span>
                            </td>
                            <td class="py-3">
                                <span class="text-dark fw-semibold">Rp {{ number_format($pesanan->total_amount) }}</span>
                            </td>
                            <td class="py-3">
                                {!! $pesanan->status_pengiriman_badge !!}
                            </td>
                            <td class="py-3 text-muted">
                                {{ $pesanan->created_at->format('d M Y') }}<br>
                                <small>{{ $pesanan->created_at->format('H:i') }}</small>
                            </td>
                            <td class="py-3 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    @if($pesanan->status_pengiriman === 'pending')
                                    <form action="{{ route('pelacakan.updateStatus', $pesanan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pengiriman" value="dikemas">
                                        <button type="submit" class="btn btn-sm btn-warning" title="Kemas Pesanan">
                                            <i class="bi bi-box-seam"></i>
                                            <span class="d-none d-md-inline ms-1">Kemas</span>
                                        </button>
                                    </form>
                                    @endif

                                    @if($pesanan->status_pengiriman === 'dikemas')
                                    <form action="{{ route('pelacakan.updateStatus', $pesanan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pengiriman" value="dikirim">
                                        <button type="submit" class="btn btn-sm btn-info" title="Kirim Pesanan">
                                            <i class="bi bi-truck"></i>
                                            <span class="d-none d-md-inline ms-1">Kirim</span>
                                        </button>
                                    </form>
                                    @endif

                                    @if($pesanan->status_pengiriman === 'dikirim')
                                    <span class="text-info small"><i class="bi bi-truck"></i> Dalam Pengiriman</span>
                                    @endif

                                    @if($pesanan->status_pengiriman === 'diterima')
                                    <span class="text-success small"><i class="bi bi-check-lg"></i> Selesai</span>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="showDetail({{ $pesanan->id }})" title="Detail">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-none d-md-inline ms-1">Detail</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fa-3x mb-3 d-block" style="color: #cbd5e1;"></i>
                                Belum ada pesanan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($pesanans->hasPages())
        <div class="card-footer py-3" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
            {{ $pesanans->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();

    fetch('/pembayaran/' + id)
        .then(res => res.json())
        .then(data => {
            let items = '';
            let parsedItems = typeof data.items === 'string' ? JSON.parse(data.items) : data.items;

            if (Array.isArray(parsedItems)) {
                parsedItems.forEach(item => {
                    items += '<tr>' +
                        '<td>' + (item.nama || item.nama_barang || 'N/A') + '</td>' +
                        '<td>' + item.quantity + '</td>' +
                        '<td>Rp ' + new Intl.NumberFormat('id-ID').format(item.harga || 0) + '</td>' +
                        '<td>Rp ' + new Intl.NumberFormat('id-ID').format((item.harga || 0) * item.quantity) + '</td>' +
                        '</tr>';
                });
            }

            document.getElementById('detailContent').innerHTML =
                '<div class="row mb-4">' +
                    '<div class="col-md-6">' +
                        '<h6 class="text-muted mb-2">Informasi Pesanan</h6>' +
                        '<p class="mb-1"><strong>Order ID:</strong> <span class="badge bg-primary">' + data.order_id + '</span></p>' +
                        '<p class="mb-1"><strong>Tanggal:</strong> ' + new Date(data.created_at).toLocaleDateString('id-ID') + '</p>' +
                        '<p class="mb-1"><strong>Metode Pembayaran:</strong> ' + (data.metode_pembayaran || 'N/A') + '</p>' +
                    '</div>' +
                    '<div class="col-md-6">' +
                        '<h6 class="text-muted mb-2">Informasi Pelanggan</h6>' +
                        '<p class="mb-1"><strong>Nama:</strong> ' + data.nama_lengkap + '</p>' +
                        '<p class="mb-1"><strong>No. HP:</strong> ' + data.telepon + '</p>' +
                        '<p class="mb-1"><strong>Alamat:</strong> ' + data.alamat + '</p>' +
                    '</div>' +
                '</div>' +
                '<h6 class="text-muted mb-2">Item Pesanan</h6>' +
                '<div class="table-responsive">' +
                    '<table class="table table-sm">' +
                        '<thead>' +
                            '<tr>' +
                                '<th>Produk</th>' +
                                '<th>Qty</th>' +
                                '<th>Harga</th>' +
                                '<th>Subtotal</th>' +
                            '</tr>' +
                        '</thead>' +
                        '<tbody>' + items + '</tbody>' +
                        '<tfoot>' +
                            '<tr>' +
                                '<td colspan="3" class="text-end"><strong>Total:</strong></td>' +
                                '<td><strong class="text-primary">Rp ' + new Intl.NumberFormat('id-ID').format(data.total_amount) + '</strong></td>' +
                            '</tr>' +
                        '</tfoot>' +
                    '</table>' +
                '</div>' +
                (data.catatan ? '<div class="mt-3"><h6 class="text-muted">Catatan:</h6><p>' + data.catatan + '</p></div>' : '');
        })
        .catch(err => {
            document.getElementById('detailContent').innerHTML = '<p class="text-danger text-center">Gagal memuat data</p>';
        });
}
</script>
@endpush
