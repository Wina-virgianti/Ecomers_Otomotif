@extends('layouts.customer')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('welcome') }}" class="text-decoration-none" style="color: #f97316;">Beranda</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('pesanan.index') }}" class="text-decoration-none" style="color: #f97316;">Pesanan</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $pesanan->order_id }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <!-- Detail Pesanan -->
                <div class="col-lg-8 mb-4">
                    <!-- Order Info -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-receipt me-2" style="color: #f97316;"></i>Detail Pesanan
                                </h5>
                                {!! $pesanan->status_badge !!}
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <small class="text-muted d-block">ID Pesanan</small>
                                    <span class="fw-bold" style="color: #f97316;">{{ $pesanan->order_id }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Tanggal Pemesanan</small>
                                    <span class="fw-semibold">{{ $pesanan->created_at->format('d F Y, H:i') }}</span>
                                </div>
                            </div>

                            <hr>

                            <h6 class="fw-semibold mb-3">Item Pesanan</h6>
                            <div class="order-items">
                                @foreach($pesanan->items as $item)
                                <div class="d-flex align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <div class="rounded d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px; background: #f8f9fa;">
                                        @if(isset($item['gambar']) && $item['gambar'])
                                            <img src="{{ asset('gambar-barang/' . $item['gambar']) }}"
                                                 alt="{{ $item['nama'] }}"
                                                 class="rounded"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <i class="bi bi-box text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-0 fw-semibold">{{ $item['nama'] }}</h6>
                                        <small class="text-muted">{{ $item['kode'] ?? '-' }}</small>
                                    </div>
                                    <div class="text-center px-3">
                                        <small class="text-muted d-block">Qty</small>
                                        <span class="fw-semibold">{{ $item['quantity'] }}</span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block">Subtotal</small>
                                        <span class="fw-semibold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold">Total Pembayaran</span>
                                    <span class="fw-bold fs-5" style="color: #f97316;">
                                        Rp {{ number_format($pesanan->total_amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bukti Pembayaran -->
                    @if($pesanan->bukti_pembayaran)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-image me-2" style="color: #f97316;"></i>Bukti Pembayaran
                            </h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="{{ asset('storage/bukti-pembayaran/' . $pesanan->bukti_pembayaran) }}"
                                 alt="Bukti Pembayaran" class="img-fluid rounded" style="max-height: 400px;">
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Sidebar Info -->
                <div class="col-lg-4">
                    <!-- Info Pemesan -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-person me-2" style="color: #f97316;"></i>Informasi Pemesan
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block">Nama Lengkap</small>
                                <span class="fw-semibold">{{ $pesanan->nama_lengkap }}</span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Email</small>
                                <span>{{ $pesanan->email }}</span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">No. Telepon</small>
                                <span>{{ $pesanan->telepon }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat</small>
                                <span>{{ $pesanan->alamat }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Pembayaran -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-credit-card me-2" style="color: #f97316;"></i>Informasi Pembayaran
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block">Metode Pembayaran</small>
                                <span class="fw-semibold">{{ $pesanan->metode_pembayaran_label }}</span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Bank Tujuan</small>
                                <span>{{ $pesanan->bank_tujuan ?? '-' }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Status</small>
                                {!! $pesanan->status_badge !!}
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    @if($pesanan->catatan)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-chat-text me-2" style="color: #f97316;"></i>Catatan
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $pesanan->catatan }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        @if($pesanan->status == 'pending' && !$pesanan->bukti_pembayaran)
                            <a href="{{ route('checkout.confirm', $pesanan->id) }}"
                               class="btn py-2" style="background: #f97316; color: white;">
                                <i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran
                            </a>
                        @endif
                        <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary py-2">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
