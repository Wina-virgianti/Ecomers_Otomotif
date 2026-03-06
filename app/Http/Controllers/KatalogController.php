<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['kategori', 'lokasi']);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != 'all') {
            $query->where('kategori_id', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $barangs = $query->where('jumlah', '>', 0)->get();
        $kategoris = Kategori::all();

        return view('katalog.index', compact('barangs', 'kategoris'));
    }

    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'lokasi']);
        return response()->json($barang);
    }
}
