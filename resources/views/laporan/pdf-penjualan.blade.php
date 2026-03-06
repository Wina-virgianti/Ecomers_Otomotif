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
        .info-box { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .info-box table { width: 100%; }
        .info-box td { padding: 5px 0; }
        .info-box .label { font-weight: bold; width: 150px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th { background: #333; color: white; padding: 10px; text-align: left; font-weight: bold; }
        table td { padding: 8px; border-bottom: 1px solid #ddd; }
        table tbody tr:hover { background: #f9f9f9; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 10px; font-weight: bold; }
        .badge.warning { background: #fbbf24; color: #000; }
        .badge.success { background: #22c55e; color: white; }
        .badge.danger { background: #ef4444; color: white; }
        .total-box { background: #e0f2fe; padding: 15px; margin-top: 20px; border-radius: 5px; }
        .total-box h3 { font-size: 16px; margin-bottom: 10px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 10px; color: #666; text-align: center; }
        .ranking { font-weight: bold; }
        .ranking.gold { color: #fbbf24; }
        .ranking.silver { color: #94a3b8; }
        .ranking.bronze { color: #fb923c; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Periode: {{ $periode }}</p>
        <p>Tanggal Cetak: {{ $tanggal_cetak }}</p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td class="label">Total Penjualan:</td>
                <td><strong>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</strong></td>
                <td class="label">Total Transaksi:</td>
                <td><strong>{{ $jumlahTransaksi }}</strong></td>
            </tr>
        </table>
    </div>

    <h3 style="margin-bottom: 10px;">Top 10 Produk Terlaris</h3>
    <table>
        <thead>
            <tr>
                <th width="10%">Ranking</th>
                <th width="45%">Nama Produk</th>
                <th width="20%">Total Terjual</th>
                <th width="25%">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produkTerlaris as $index => $produk)
            <tr>
                <td class="text-center">
                    @if($index == 0)
                        <span class="ranking gold">🏆 #{{ $index + 1 }}</span>
                    @elseif($index == 1)
                        <span class="ranking silver">🥈 #{{ $index + 1 }}</span>
                    @elseif($index == 2)
                        <span class="ranking bronze">🥉 #{{ $index + 1 }}</span>
                    @else
                        <span class="ranking">#{{ $index + 1 }}</span>
                    @endif
                </td>
                <td>{{ $produk['nama'] }}</td>
                <td><strong>{{ $produk['total_terjual'] }}</strong> unit</td>
                <td><strong>Rp {{ number_format($produk['total_pendapatan'], 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">Tidak ada data produk terlaris</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <h3 style="margin-bottom: 10px; margin-top: 30px;">Detail Transaksi Penjualan</h3>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Order ID</th>
                <th width="20%">Tanggal</th>
                <th width="30%">Customer</th>
                <th width="25%">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualan as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td><strong>{{ $p->order_id }}</strong></td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $p->nama_lengkap }}</td>
                <td><strong>Rp {{ number_format($p->total_amount, 0, ',', '.') }}</strong></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada transaksi di periode ini</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini digenerate otomatis oleh sistem InvenBar</p>
        <p>© {{ date('Y') }} InvenBar - Sistem Manajemen Inventaris</p>
    </div>
</body>
</html>
