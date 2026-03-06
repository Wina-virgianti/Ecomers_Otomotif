@extends('layouts.main')

@section('title', 'Laporan Penjualan & Produk Terlaris')

@section('content')
<style>
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 1.5rem;
        color: white;
        margin-bottom: 1.5rem;
    }
    .stat-card.success {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .stat-card h3 {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
    }
    .stat-card p {
        margin: 0;
        opacity: 0.9;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
</style>

<div class="container-fluid">
    <!-- Filter -->
    <div class="filter-card">
        <form method="GET" action="{{ route('laporan.penjualan') }}" class="row align-items-end">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Tampilkan
                </button>
                <a href="{{ route('laporan.penjualan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                   class="btn btn-danger" target="_blank">
                    <i class="bi bi-file-pdf"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Statistik -->
    <div class="row">
        <div class="col-md-6">
            <div class="stat-card">
                <p>Total Penjualan</p>
                <h3>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card success">
                <p>Total Transaksi</p>
                <h3>{{ $jumlahTransaksi }}</h3>
            </div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="table-card">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold">Top 10 Produk Terlaris</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ranking</th>
                        <th>Nama Produk</th>
                        <th>Total Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produkTerlaris as $index => $produk)
                    <tr>
                        <td>
                            @if($index == 0)
                                <span class="badge bg-warning text-dark">🏆 #{{ $index + 1 }}</span>
                            @elseif($index == 1)
                                <span class="badge bg-secondary">🥈 #{{ $index + 1 }}</span>
                            @elseif($index == 2)
                                <span class="badge bg-info">🥉 #{{ $index + 1 }}</span>
                            @else
                                <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td>{{ $produk['nama'] }}</td>
                        <td><strong>{{ $produk['total_terjual'] }}</strong> unit</td>
                        <td class="text-success fw-bold">Rp {{ number_format($produk['total_pendapatan'], 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Tidak ada data produk terlaris</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detail Penjualan -->
    <div class="table-card">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold">Detail Transaksi Penjualan</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Order ID</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><span class="text-primary fw-bold">{{ $p->order_id }}</span></td>
                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->nama_lengkap }}</td>
                        <td class="fw-bold">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</td>
                        <td>{!! $p->status_badge !!}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Tidak ada transaksi di periode ini</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
