@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4 fw-light">
        Selamat Datang, <strong>{{ auth()->user()->name }}</strong>!
    </h3>

    @include('dashboard-partials.list-kartu-total')

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6>Total Barang Terjual Per Bulan</h6>
                </div>
                @include('dashboard-partials.chart-penjualan-bulanan')
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6>Keuntungan Per Hari (7 Hari Terakhir)</h6>
                </div>
                @include('dashboard-partials.chart-keuntungan-harian')
            </div>
        </div>
    </div>
</div>
@endsection
