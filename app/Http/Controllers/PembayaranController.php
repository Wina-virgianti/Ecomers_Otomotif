<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Barang;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with('user')->latest();

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_id', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_lengkap', 'like', '%' . $request->search . '%');
            });
        }

        $pembayarans = $query->paginate(10);

        // Stats
        $totalTransaksi = Pembayaran::where('status', '!=', 'gagal')->sum('total_amount');
        $pembayaranBerhasil = Pembayaran::where('status', 'berhasil')->count();
        $menungguKonfirmasi = Pembayaran::where('status', 'pending')->count();

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalTransaksi',
            'pembayaranBerhasil',
            'menungguKonfirmasi'
        ));
    }

    /**
     * Halaman Pelacakan Pesanan untuk Admin
     */
    public function pelacakan(Request $request)
    {
        $query = Pembayaran::where('status', 'berhasil')->with('user')->latest();

        // Filter by status pengiriman
        if ($request->has('status_pengiriman') && $request->status_pengiriman != 'all') {
            $query->where('status_pengiriman', $request->status_pengiriman);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_id', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_lengkap', 'like', '%' . $request->search . '%');
            });
        }

        $pesanans = $query->paginate(10);

        // Stats
        $totalPesanan = Pembayaran::where('status', 'berhasil')->count();
        $menunggu = Pembayaran::where('status', 'berhasil')->where('status_pengiriman', 'pending')->count();
        $dikemas = Pembayaran::where('status', 'berhasil')->where('status_pengiriman', 'dikemas')->count();
        $dikirim = Pembayaran::where('status', 'berhasil')->where('status_pengiriman', 'dikirim')->count();
        $diterima = Pembayaran::where('status', 'berhasil')->where('status_pengiriman', 'diterima')->count();

        return view('admin.pelacakan.index', compact(
            'pesanans',
            'totalPesanan',
            'menunggu',
            'dikemas',
            'dikirim',
            'diterima'
        ));
    }

    public function show(Pembayaran $pembayaran)
    {
        return response()->json($pembayaran->load('user'));
    }

    public function updateStatus(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status' => 'required|in:pending,berhasil,gagal'
        ]);

        $oldStatus = $pembayaran->status;
        $pembayaran->update(['status' => $request->status]);

        // Jika status berubah menjadi gagal, kembalikan stok barang
        if ($oldStatus !== 'gagal' && $request->status === 'gagal') {
            $this->kembalikanStok($pembayaran);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui');
    }

    /**
     * Update status pengiriman (admin/petugas)
     */
    public function updateStatusPengiriman(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'status_pengiriman' => 'required|in:pending,dikemas,dikirim,diterima'
        ]);

        $pembayaran->update(['status_pengiriman' => $request->status_pengiriman]);

        return redirect()->back()->with('success', 'Status pengiriman berhasil diperbarui');
    }

    /**
     * User konfirmasi pesanan diterima
     */
    public function konfirmasiDiterima(Pembayaran $pembayaran)
    {
        // Pastikan hanya pemilik pesanan yang bisa konfirmasi
        if ($pembayaran->user_id !== auth()->user()->id) {
            abort(403);
        }

        // Hanya bisa konfirmasi jika status pengiriman adalah 'dikirim'
        if ($pembayaran->status_pengiriman !== 'dikirim') {
            return redirect()->back()->with('error', 'Pesanan belum dikirim');
        }

        $pembayaran->update(['status_pengiriman' => 'diterima']);

        return redirect()->back()->with('success', 'Pesanan berhasil dikonfirmasi diterima');
    }

    /**
     * Kembalikan stok barang saat pembayaran gagal
     */
    private function kembalikanStok(Pembayaran $pembayaran)
    {
        $items = is_string($pembayaran->items) ? json_decode($pembayaran->items, true) : $pembayaran->items;

        if (is_array($items)) {
            foreach ($items as $item) {
                $barangId = $item['barang_id'] ?? null;
                $qty = $item['quantity'] ?? 0;

                if ($barangId && $qty > 0) {
                    $barang = Barang::find($barangId);
                    if ($barang) {
                        $barang->increment('jumlah', $qty);
                    }
                }
            }
        }
    }

    public function destroy(Pembayaran $pembayaran)
    {
        // Hanya bisa hapus jika status bukan pending
        if ($pembayaran->status === 'pending') {
            return redirect()->back()->with('error', 'Pesanan dengan status pending tidak bisa dihapus.');
        }
        $pembayaran->delete();
        return redirect()->route('pembayaran.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
