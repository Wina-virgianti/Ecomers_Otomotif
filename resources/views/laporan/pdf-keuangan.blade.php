<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #333; padding-bottom: 15px; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .header p { color: #666; }
        .summary-box { display: table; width: 100%; margin-bottom: 30px; }
        .summary-item { display: table-cell; width: 33.33%; padding: 15px; text-align: center; border: 2px solid #ddd; }
        .summary-item.pendapatan { border-color: #22c55e; background: #f0fdf4; }
        .summary-item.kerugian { border-color: #ef4444; background: #fef2f2; }
        .summary-item.keuntungan { border-color: #3b82f6; background: #eff6ff; }
        .summary-item h4 { font-size: 11px; color: #666; margin-bottom: 8px; }
        .summary-item h2 { font-size: 18px; margin-bottom: 5px; }
        .summary-item.pendapatan h2 { color: #22c55e; }
        .summary-item.kerugian h2 { color: #ef4444; }
        .summary-item.keuntungan h2 { color: #3b82f6; }
        .summary-item p { font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th { background: #333; color: white; padding: 10px; text-align: left; font-weight: bold; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; }
        table tbody tr:hover { background: #f9f9f9; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 10px; color: #666; text-align: center; }
        .info-box { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .progress-bar { height: 20px; background: #e5e7eb; border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; background: #22c55e; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Periode: {{ $periode }}</p>
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>

    <div class="summary-box">
        <div class="summary-item pendapatan">
            <h4>TOTAL PENDAPATAN</h4>
            <h2>Rp {{ number_format($pendapatan, 0, ',', '.') }}</h2>
            <p>{{ $totalTransaksiBerhasil }} transaksi berhasil</p>
        </div>
        <div class="summary-item kerugian">
            <h4>TOTAL KERUGIAN</h4>
            <h2>Rp {{ number_format($kerugian, 0, ',', '.') }}</h2>
            <p>{{ $totalTransaksiGagal }} transaksi gagal</p>
        </div>
        <div class="summary-item keuntungan">
            <h4>KEUNTUNGAN BERSIH</h4>
            <h2>Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}</h2>
            <p>Rata-rata: Rp {{ number_format($rataRataPendapatan, 0, ',', '.') }}/transaksi</p>
        </div>
    </div>

    <h3 style="margin-bottom: 10px;">Rincian Pendapatan Harian</h3>
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="40%">Tanggal</th>
                <th width="30%">Total Pendapatan</th>
                <th width="20%">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @php $maxPendapatan = $dataHarian->max('total') ?? 1; @endphp
            @forelse($dataHarian as $index => $data)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d F Y') }}</td>
                <td><strong>Rp {{ number_format($data->total, 0, ',', '.') }}</strong></td>
                <td class="text-center">{{ $maxPendapatan > 0 ? number_format(($data->total / $maxPendapatan) * 100, 1) : 0 }}%</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada data di periode ini</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background: #f5f5f5; font-weight: bold;">
                <td colspan="2" class="text-right">TOTAL PENDAPATAN:</td>
                <td colspan="2"><strong>Rp {{ number_format($pendapatan, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="info-box">
        <h4 style="margin-bottom: 10px;">Analisis Keuangan</h4>
        <p>
            ✓ Periode ini mencatat total pendapatan sebesar <strong>Rp {{ number_format($pendapatan, 0, ',', '.') }}</strong> dari {{ $totalTransaksiBerhasil }} transaksi berhasil.<br>
            ✓ Kerugian tercatat sebesar <strong>Rp {{ number_format($kerugian, 0, ',', '.') }}</strong> dari {{ $totalTransaksiGagal }} transaksi gagal.<br>
            ✓ Keuntungan bersih yang diperoleh adalah <strong>Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}</strong>.<br>
            ✓ Rata-rata pendapatan per transaksi: <strong>Rp {{ number_format($rataRataPendapatan, 0, ',', '.') }}</strong>
        </p>
    </div>

    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh sistem InvenBar</p>
        <p>© {{ date('Y') }} InvenBar - Sistem Manajemen Inventaris</p>
    </div>
</body>
</html>
