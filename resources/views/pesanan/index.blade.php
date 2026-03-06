@extends('layouts.customer')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Pesanan Saya</h2>
                    <p class="text-muted mb-0">Riwayat pesanan dan status pembayaran</p>
                </div>
                <a href="{{ route('katalog.index') }}" class="btn" style="background: #f97316; color: white;">
                    <i class="bi bi-cart-plus me-2"></i>Belanja Lagi
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($pesanans->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background: #f8fafc;">
                                    <tr>
                                        <th class="px-4 py-3">ID Pesanan</th>
                                        <th class="py-3">Tanggal</th>
                                        <th class="py-3">Total Item</th>
                                        <th class="py-3">Total</th>
                                        <th class="py-3">Pembayaran</th>
                                        <th class="py-3">Pengiriman</th>
                                        <th class="py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pesanans as $pesanan)
                                    <tr>
                                        <td class="px-4">
                                            <span class="fw-semibold" style="color: #f97316;">{{ $pesanan->order_id }}</span>
                                        </td>
                                        <td>
                                            <span>{{ $pesanan->created_at->format('d M Y') }}</span>
                                            <small class="text-muted d-block">{{ $pesanan->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            @php
                                                $items = is_string($pesanan->items) ? json_decode($pesanan->items, true) : $pesanan->items;
                                                $totalQty = 0;
                                                if (is_array($items)) {
                                                    foreach ($items as $item) {
                                                        $totalQty += $item['quantity'] ?? 0;
                                                    }
                                                }
                                            @endphp
                                            <span>{{ $totalQty }} item</span>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}</span>
                                        </td>
                                        <td>{!! $pesanan->status_badge !!}</td>
                                        <td>
                                            {!! $pesanan->status_pengiriman_badge !!}
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                                <a href="{{ route('pesanan.show', $pesanan->id) }}"
                                                   class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                @if($pesanan->status == 'pending' && !$pesanan->bukti_pembayaran)
                                                    <a href="{{ route('checkout.confirm', $pesanan->id) }}"
                                                       class="btn btn-sm" style="background: #f97316; color: white;">
                                                        <i class="bi bi-upload"></i> Bayar
                                                    </a>
                                                @endif
                                                @if($pesanan->status == 'berhasil' && $pesanan->status_pengiriman == 'dikirim')
                                                    <form action="{{ route('pesanan.konfirmasiDiterima', $pesanan) }}" method="POST" class="d-inline"
                                                          onsubmit="return confirm('Konfirmasi bahwa pesanan sudah diterima?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            <i class="bi bi-check-lg"></i> Diterima
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Status Legend -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-info-circle me-2"></i>Keterangan Status Pengiriman</h6>
                        <div class="d-flex flex-wrap gap-3">
                            <span><span class="badge bg-secondary">Menunggu</span> Menunggu dikemas</span>
                            <span><span class="badge bg-warning text-dark">Dikemas</span> Pesanan sedang dikemas</span>
                            <span><span class="badge bg-info">Dikirim</span> Pesanan dalam perjalanan</span>
                            <span><span class="badge bg-success">Diterima</span> Pesanan telah sampai</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $pesanans->links() }}
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-bag-x mb-3" style="font-size: 80px; color: #e2e8f0;"></i>
                        <h4 class="fw-semibold mb-2">Belum Ada Pesanan</h4>
                        <p class="text-muted mb-4">Anda belum memiliki riwayat pesanan</p>
                        <a href="{{ route('katalog.index') }}" class="btn px-4 py-2"
                           style="background: linear-gradient(135deg, #f97316, #ea580c); color: white;">
                            <i class="bi bi-cart-plus me-2"></i>Mulai Belanja
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
