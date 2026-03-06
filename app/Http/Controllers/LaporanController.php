<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Laporan Penjualan & Produk Terlaris
     */
    public function penjualan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Data Penjualan
        $penjualan = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Total Penjualan
        $totalPenjualan = $penjualan->sum('total_amount');
        $jumlahTransaksi = $penjualan->count();

        // Produk Terlaris - mengambil dari items JSON di pembayaran
        $produkTerlaris = [];
        foreach ($penjualan as $p) {
            $items = is_string($p->items) ? json_decode($p->items, true) : $p->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $barangId = $item['barang_id'] ?? null;
                    $qty = $item['quantity'] ?? 0;
                    $namaBarang = $item['nama'] ?? ($item['nama_barang'] ?? 'Unknown');

                    if ($barangId) {
                        if (!isset($produkTerlaris[$barangId])) {
                            $produkTerlaris[$barangId] = [
                                'nama' => $namaBarang,
                                'total_terjual' => 0,
                                'total_pendapatan' => 0
                            ];
                        }
                        $produkTerlaris[$barangId]['total_terjual'] += $qty;
                        $produkTerlaris[$barangId]['total_pendapatan'] += ($item['harga'] ?? 0) * $qty;
                    }
                }
            }
        }

        // Sort by total terjual
        usort($produkTerlaris, function($a, $b) {
            return $b['total_terjual'] - $a['total_terjual'];
        });

        // Take top 10
        $produkTerlaris = array_slice($produkTerlaris, 0, 10);

        return view('laporan.penjualan', compact(
            'penjualan',
            'produkTerlaris',
            'totalPenjualan',
            'jumlahTransaksi',
            'bulan',
            'tahun'
        ));
    }

    /**
     * Cetak PDF Laporan Penjualan
     */
    public function cetakPenjualan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $penjualan = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPenjualan = $penjualan->sum('total_amount');
        $jumlahTransaksi = $penjualan->count();

        // Produk Terlaris
        $produkTerlaris = [];
        foreach ($penjualan as $p) {
            $items = is_string($p->items) ? json_decode($p->items, true) : $p->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $barangId = $item['barang_id'] ?? null;
                    $qty = $item['quantity'] ?? 0;
                    $namaBarang = $item['nama'] ?? ($item['nama_barang'] ?? 'Unknown');

                    if ($barangId) {
                        if (!isset($produkTerlaris[$barangId])) {
                            $produkTerlaris[$barangId] = [
                                'nama' => $namaBarang,
                                'total_terjual' => 0,
                                'total_pendapatan' => 0
                            ];
                        }
                        $produkTerlaris[$barangId]['total_terjual'] += $qty;
                        $produkTerlaris[$barangId]['total_pendapatan'] += ($item['harga'] ?? 0) * $qty;
                    }
                }
            }
        }

        usort($produkTerlaris, function($a, $b) {
            return $b['total_terjual'] - $a['total_terjual'];
        });
        $produkTerlaris = array_slice($produkTerlaris, 0, 10);

        $namaBulan = Carbon::create()->month((int) $bulan)->translatedFormat('F');

        $data = [
            'title' => 'Laporan Penjualan & Produk Terlaris',
            'periode' => "$namaBulan $tahun",
            'penjualan' => $penjualan,
            'produkTerlaris' => $produkTerlaris,
            'totalPenjualan' => $totalPenjualan,
            'jumlahTransaksi' => $jumlahTransaksi,
            'tanggal_cetak' => now()->translatedFormat('d F Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf-penjualan', $data);
        return $pdf->stream("laporan-penjualan-$namaBulan-$tahun.pdf");
    }

    /**
     * Laporan Keuntungan & Kerugian
     */
    public function keuangan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Pendapatan dari penjualan berhasil
        $pendapatan = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('total_amount');

        // Hitung detail per hari
        $dataHarian = Pembayaran::selectRaw('DATE(created_at) as tanggal, SUM(total_amount) as total')
            ->where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // Kerugian dari pembayaran gagal atau refund (simulasi)
        $kerugian = Pembayaran::where('status', 'gagal')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count() * 5000; // Asumsi biaya admin per transaksi gagal

        $keuntunganBersih = $pendapatan - $kerugian;

        // Statistik
        $totalTransaksiBerhasil = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalTransaksiGagal = Pembayaran::where('status', 'gagal')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $rataRataPendapatan = $totalTransaksiBerhasil > 0
            ? $pendapatan / $totalTransaksiBerhasil
            : 0;

        return view('laporan.keuangan', compact(
            'pendapatan',
            'kerugian',
            'keuntunganBersih',
            'dataHarian',
            'totalTransaksiBerhasil',
            'totalTransaksiGagal',
            'rataRataPendapatan',
            'bulan',
            'tahun'
        ));
    }

    /**
     * Cetak PDF Laporan Keuangan
     */
    public function cetakKeuangan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $pendapatan = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->sum('total_amount');

        $dataHarian = Pembayaran::selectRaw('DATE(created_at) as tanggal, SUM(total_amount) as total')
            ->where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $kerugian = Pembayaran::where('status', 'gagal')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count() * 5000;

        $keuntunganBersih = $pendapatan - $kerugian;

        $totalTransaksiBerhasil = Pembayaran::where('status', 'berhasil')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalTransaksiGagal = Pembayaran::where('status', 'gagal')
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $rataRataPendapatan = $totalTransaksiBerhasil > 0
            ? $pendapatan / $totalTransaksiBerhasil
            : 0;

        $namaBulan = Carbon::create()->month((int) $bulan)->translatedFormat('F');

        $data = [
            'title' => 'Laporan Keuntungan & Kerugian',
            'periode' => "$namaBulan $tahun",
            'pendapatan' => $pendapatan,
            'kerugian' => $kerugian,
            'keuntunganBersih' => $keuntunganBersih,
            'dataHarian' => $dataHarian,
            'totalTransaksiBerhasil' => $totalTransaksiBerhasil,
            'totalTransaksiGagal' => $totalTransaksiGagal,
            'rataRataPendapatan' => $rataRataPendapatan,
            'tanggal_cetak' => now()->translatedFormat('d F Y')
        ];

        $pdf = Pdf::loadView('laporan.pdf-keuangan', $data);
        return $pdf->stream("laporan-keuangan-$namaBulan-$tahun.pdf");
    }
}
