<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('barang.kategori')->where('user_id', Auth::id())->get();
        $subtotal = $carts->sum(function($cart) {
            return $cart->quantity * ($cart->barang->harga ?? 0);
        });

        return view('cart.index', compact('carts', 'subtotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $cart = Cart::where('user_id', Auth::id())
                    ->where('barang_id', $request->barang_id)
                    ->first();

        if ($cart) {
            $cart->increment('quantity', $request->quantity ?? 1);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'barang_id' => $request->barang_id,
                'quantity' => $request->quantity ?? 1
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil ditambahkan ke keranjang',
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->update(['quantity' => $request->quantity]);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang diperbarui'
        ]);
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang');
    }

    public function count()
    {
        $count = Auth::check() ? Cart::where('user_id', Auth::id())->sum('quantity') : 0;
        return response()->json(['count' => $count]);
    }
}
