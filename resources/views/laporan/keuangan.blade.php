@extends('layouts.main')

@section('title', 'Laporan Keuntungan & Kerugian')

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
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 1.5rem;
    }
    .stat-card.pendapatan {
        border-left: 4px solid #22c55e;
    }
    .stat-card.kerugian {
        border-left: 4px solid #ef4444;
    }
    .stat-card.keuntungan {
        border-left: 4px solid #3b82f6;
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
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        overflow: hidden;
    }
</style>

<div class="container-fluid">
    <!-- Filter -->
    <div class="filter-card">
        <form method="GET" action="{{ route('laporan.keuangan') }}" class="row align-items-end">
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
                <a href="{{ route('laporan.keuangan.cetak', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                   class="btn btn-danger" target="_blank">
                    <i class="bi bi-file-pdf"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Ringkasan Keuangan -->
    <div class="row">
        <div class="col-md-4">
            <div class="stat-card pendapatan">
                <h6>Total Pendapatan</h6>
                <h3 class="text-success">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3>
                <small class="text-muted">{{ $totalTransaksiBerhasil }} transaksi berhasil</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card kerugian">
                <h6>Total Kerugian</h6>
                <h3 class="text-danger">Rp {{ number_format($kerugian, 0, ',', '.') }}</h3>
                <small class="text-muted">{{ $totalTransaksiGagal }} transaksi gagal</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card keuntungan">
                <h6>Keuntungan Bersih</h6>
                <h3 class="text-primary">Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}</h3>
                <small class="text-muted">Rata-rata: Rp {{ number_format($rataRataPendapatan, 0, ',', '.') }}/transaksi</small>
            </div>
        </div>
    </div>

    <!-- Chart Pendapatan Harian -->
    <div class="table-card mb-4">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold">Grafik Pendapatan Harian</h5>
        </div>
        <div class="p-3">
            <canvas id="dailyIncomeChart" height="100"></canvas>
        </div>
    </div>

    <!-- Detail Harian -->
    <div class="table-card">
        <div class="p-3 border-bottom">
            <h5 class="mb-0 fw-bold">Rincian Pendapatan Harian</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @php $maxPendapatan = $dataHarian->max('total') ?? 1; @endphp
                    @forelse($dataHarian as $data)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d F Y') }}</td>
                        <td class="fw-bold">Rp {{ number_format($data->total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p class="mb-0 mt-2">Tidak ada data di periode ini</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('dailyIncomeChart');
    const dataHarian = {!! json_encode($dataHarian) !!};

    const labels = dataHarian.map(d => {
        const date = new Date(d.tanggal);
        return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
    });

    const values = dataHarian.map(d => d.total);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: values,
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#22c55e',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + new Intl.NumberFormat('id-ID', {
                                notation: 'compact',
                                compactDisplay: 'short'
                            }).format(value);
                        }
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
