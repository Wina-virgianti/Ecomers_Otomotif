<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DokumentasiController extends Controller
{
    public function index()
    {
        return view('dokumentasi.index');
    }

    public function migrations()
    {
        return view('dokumentasi.migrations');
    }

    public function models()
    {
        return view('dokumentasi.models');
    }

    public function controllers()
    {
        return view('dokumentasi.controllers');
    }

    public function views()
    {
        return view('dokumentasi.views');
    }

    public function viewsDetail()
    {
        return view('dokumentasi.views-detail');
    }
}
