@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('welcome') }}" class="text-decoration-none" style="color: #f97316;">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-decoration-none" style="color: #f97316;">Keranjang</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0">Checkout</h2>
                <p class="text-muted">Lengkapi data untuk melanjutkan pemesanan</p>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row">
                    <!-- Form Data Pelanggan -->
                    <div class="col-lg-7 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-person-fill me-2" style="color: #f97316;"></i>Data Pemesan
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                           id="nama_lengkap" name="nama_lengkap"
                                           value="{{ old('nama_lengkap', auth()->user()->name) }}" required>
                                    @error('nama_lengkap')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email"
                                           value="{{ old('email', auth()->user()->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="telepon" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('telepon') is-invalid @enderror"
                                           id="telepon" name="telepon"
                                           value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required>
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('alamat') is-invalid @enderror"
                                              id="alamat" name="alamat" rows="3"
                                              placeholder="Masukkan alamat lengkap..." required>{{ old('alamat') }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="catatan" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="2"
                                              placeholder="Catatan tambahan untuk pesanan...">{{ old('catatan') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div class="card border-0 shadow-sm mt-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-credit-card-fill me-2" style="color: #f97316;"></i>Metode Pembayaran
                                </h5>
                            </div>
                            <div class="card-body">
                                @error('metode_pembayaran')
                                    <div class="alert alert-danger py-2">{{ $message }}</div>
                                @enderror

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check payment-option">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                   id="transfer_bca" value="transfer_bca" {{ old('metode_pembayaran') == 'transfer_bca' ? 'checked' : '' }}>
                                            <label class="form-check-label d-flex align-items-center" for="transfer_bca">
                                                <div class="bank-icon me-3" style="background: #1a4789;">
                                                    <span class="text-white fw-bold small">BCA</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">Transfer Bank BCA</span>
                                                    <small class="d-block text-muted">Virtual Account</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check payment-option">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                   id="transfer_bni" value="transfer_bni" {{ old('metode_pembayaran') == 'transfer_bni' ? 'checked' : '' }}>
                                            <label class="form-check-label d-flex align-items-center" for="transfer_bni">
                                                <div class="bank-icon me-3" style="background: #f15a22;">
                                                    <span class="text-white fw-bold small">BNI</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">Transfer Bank BNI</span>
                                                    <small class="d-block text-muted">Virtual Account</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check payment-option">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                   id="transfer_mandiri" value="transfer_mandiri" {{ old('metode_pembayaran') == 'transfer_mandiri' ? 'checked' : '' }}>
                                            <label class="form-check-label d-flex align-items-center" for="transfer_mandiri">
                                                <div class="bank-icon me-3" style="background: #003868;">
                                                    <span class="text-white fw-bold small" style="font-size: 10px;">MDR</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">Transfer Bank Mandiri</span>
                                                    <small class="d-block text-muted">Virtual Account</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-check payment-option">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran"
                                                   id="transfer_bri" value="transfer_bri" {{ old('metode_pembayaran') == 'transfer_bri' ? 'checked' : '' }}>
                                            <label class="form-check-label d-flex align-items-center" for="transfer_bri">
                                                <div class="bank-icon me-3" style="background: #00529c;">
                                                    <span class="text-white fw-bold small">BRI</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">Transfer Bank BRI</span>
                                                    <small class="d-block text-muted">Virtual Account</small>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Pesanan -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0 fw-semibold">
                                    <i class="bi bi-receipt me-2" style="color: #f97316;"></i>Ringkasan Pesanan
                                </h5>
                            </div>
                            <div class="card-body">
                                <!-- Item List -->
                                <div class="order-items mb-3" style="max-height: 300px; overflow-y: auto;">
                                    @foreach($cartItems as $item)
                                    <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                        <div class="position-relative">
                                            @if($item->barang->gambar)
                                                <img src="{{ asset('gambar-barang/' . $item->barang->gambar) }}"
                                                     alt="{{ $item->barang->nama_barang }}"
                                                     class="rounded"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="rounded d-flex align-items-center justify-content-center"
                                                     style="width: 60px; height: 60px; background: #f8f9fa;">
                                                    <i class="bi bi-box text-muted"></i>
                                                </div>
                                            @endif
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                                                  style="background: #f97316; font-size: 10px;">
                                                {{ $item->quantity }}
                                            </span>
                                        </div>
                                        <div class="ms-3 flex-grow-1">
                                            <h6 class="mb-0 small fw-semibold">{{ $item->barang->nama_barang }}</h6>
                                            <small class="text-muted">{{ $item->barang->kode_barang }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-semibold">Rp {{ number_format($item->barang->harga * $item->quantity, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Subtotal -->
                                <div class="border-top pt-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Subtotal ({{ $cartItems->sum('quantity') }} item)</span>
                                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="text-muted">Biaya Admin</span>
                                        <span class="text-success">Gratis</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between">
                                        <span class="fw-bold">Total Pembayaran</span>
                                        <span class="fw-bold fs-5" style="color: #f97316;">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn w-100 mt-4 py-3"
                                        style="background: linear-gradient(135deg, #f97316, #ea580c); color: white; font-weight: 600;">
                                    <i class="bi bi-lock-fill me-2"></i>Bayar Sekarang
                                </button>

                                <p class="text-center text-muted small mt-3 mb-0">
                                    <i class="bi bi-shield-check me-1"></i>
                                    Transaksi aman & terenkripsi
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .payment-option {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .payment-option:hover {
        border-color: #f97316;
        background: #fff7ed;
    }

    .payment-option .form-check-input:checked ~ .form-check-label {
        color: #f97316;
    }

    .payment-option:has(.form-check-input:checked) {
        border-color: #f97316;
        background: #fff7ed;
    }

    .bank-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-control:focus {
        border-color: #f97316;
        box-shadow: 0 0 0 0.25rem rgba(249, 115, 22, 0.15);
    }

    .form-check-input:checked {
        background-color: #f97316;
        border-color: #f97316;
    }

    .order-items::-webkit-scrollbar {
        width: 5px;
    }

    .order-items::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .order-items::-webkit-scrollbar-thumb {
        background: #f97316;
        border-radius: 10px;
    }
</style>
@endsection
