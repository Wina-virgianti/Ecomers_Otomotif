<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pembayaran::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Pembayaran $pesanan)
    {
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        return view('pesanan.show', compact('pesanan'));
    }
}
