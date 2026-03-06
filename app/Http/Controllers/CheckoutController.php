<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Pembayaran;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('barang.kategori')->where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang kosong');
        }

        $total = $cartItems->sum(function ($cart) {
            return $cart->quantity * ($cart->barang->harga ?? 0);
        });

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|in:transfer_bca,transfer_bni,transfer_mandiri,transfer_bri',
        ]);

        $carts = Cart::with('barang')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return redirect()->route('katalog.index')->with('error', 'Keranjang kosong');
        }

        $items = $carts->map(function ($cart) {
            return [
                'barang_id' => $cart->barang_id,
                'kode' => $cart->barang->kode_barang,
                'nama' => $cart->barang->nama_barang,
                'quantity' => $cart->quantity,
                'harga' => $cart->barang->harga,
                'subtotal' => $cart->quantity * $cart->barang->harga,
                'gambar' => $cart->barang->gambar,
            ];
        })->toArray();

        $totalAmount = collect($items)->sum('subtotal');

        // Get bank account based on payment method
        $bankMap = [
            'transfer_bca' => env('BANK_BCA_REKENING', '1234567890'),
            'transfer_bni' => env('BANK_BNI_REKENING', '0987654321'),
            'transfer_mandiri' => env('BANK_MANDIRI_REKENING', '1357924680'),
            'transfer_bri' => env('BANK_BRI_REKENING', '2468013579'),
        ];

        $pembayaran = Pembayaran::create([
            'order_id' => Pembayaran::generateOrderId(),
            'user_id' => Auth::id(),
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'total_amount' => $totalAmount,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bank_tujuan' => $bankMap[$request->metode_pembayaran] ?? null,
            'items' => $items,
            'catatan' => $request->catatan,
        ]);

        // Kurangi stok barang saat pesanan dibuat (status pending)
        foreach ($items as $item) {
            $barangId = $item['barang_id'] ?? null;
            $qty = $item['quantity'] ?? 0;

            if ($barangId && $qty > 0) {
                $barang = Barang::find($barangId);
                if ($barang) {
                    $barang->decrement('jumlah', $qty);
                }
            }
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('checkout.confirm', $pembayaran);
    }

    public function confirm(Pembayaran $pembayaran)
    {
        if ($pembayaran->user_id !== Auth::id()) {
            abort(403);
        }

        // Get bank account based on payment method
        $bankAccounts = [
            'transfer_bca' => env('BANK_BCA_REKENING', '1234567890'),
            'transfer_bni' => env('BANK_BNI_REKENING', '0987654321'),
            'transfer_mandiri' => env('BANK_MANDIRI_REKENING', '1357924680'),
            'transfer_bri' => env('BANK_BRI_REKENING', '2468013579'),
        ];

        $bankAccountNames = [
            'transfer_bca' => env('BANK_BCA_NAME', 'PT InvenBar'),
            'transfer_bni' => env('BANK_BNI_NAME', 'PT InvenBar'),
            'transfer_mandiri' => env('BANK_MANDIRI_NAME', 'PT InvenBar'),
            'transfer_bri' => env('BANK_BRI_NAME', 'PT InvenBar'),
        ];

        $bankAccount = $bankAccounts[$pembayaran->metode_pembayaran] ?? $bankAccounts['transfer_bca'];
        $bankAccountName = $bankAccountNames[$pembayaran->metode_pembayaran] ?? $bankAccountNames['transfer_bca'];

        return view('checkout.confirm', compact('pembayaran', 'bankAccount', 'bankAccountName'));
    }

    public function uploadBukti(Request $request, Pembayaran $pembayaran)
    {
        if ($pembayaran->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $filename = 'bukti_' . $pembayaran->order_id . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Store in storage/app/public/bukti-pembayaran
            $path = $file->storeAs('bukti-pembayaran', $filename, 'public');

            $pembayaran->update(['bukti_pembayaran' => $filename]);
        }

        return redirect()->route('pesanan.index')->with('success', 'Bukti pembayaran berhasil dikirim! Silakan tunggu konfirmasi dari admin.');
    }
}
