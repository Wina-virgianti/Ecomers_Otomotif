@extends('layouts.customer')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Alert -->
            <div class="text-center mb-5">
                <div class="success-icon mb-4">
                    <i class="bi bi-hourglass-split" style="font-size: 80px; color: #10b981;"></i>
                </div>
                <h2 class="fw-bold mb-2">Pesanan Berhasil Dibuat!</h2>
                <p class="text-muted mb-0">Silahkan selesaikan pembayaran sebelum batas waktu</p>
            </div>

            <!-- Order Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <small class="text-muted d-block">ID Pesanan</small>
                            <span class="fw-bold fs-5" style="color: #f97316;">{{ $pembayaran->order_id }}</span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted d-block">Total Pembayaran</small>
                            <span class="fw-bold fs-4" style="color: #1e293b;">Rp {{ number_format($pembayaran->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transfer Instructions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-bank me-2" style="color: #f97316;"></i>Instruksi Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert mb-4" style="background: #fff7ed; border: 1px solid #fed7aa;">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-history me-3 fs-4" style="color: #f97316;"></i>
                            <div>
                                <strong>Selesaikan pembayaran dalam 24 jam</strong>
                                <p class="mb-0 small text-muted">Pesanan akan otomatis dibatalkan jika tidak ada pembayaran</p>
                            </div>
                        </div>
                    </div>

                    <p class="mb-3">Transfer ke rekening {{ $pembayaran->metode_pembayaran_label }}:</p>

                    <div class="bank-details p-4 rounded-3 mb-4" style="background: #f8fafc; border: 2px dashed #e2e8f0;">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                @php
                                    $bankColors = [
                                        'transfer_bca' => '#1a4789',
                                        'transfer_bni' => '#f15a22',
                                        'transfer_mandiri' => '#003868',
                                        'transfer_bri' => '#00529c',
                                    ];
                                    $bankLabels = [
                                        'transfer_bca' => 'BCA',
                                        'transfer_bni' => 'BNI',
                                        'transfer_mandiri' => 'MDR',
                                        'transfer_bri' => 'BRI',
                                    ];
                                @endphp
                                <div class="bank-icon-lg" style="background: {{ $bankColors[$pembayaran->metode_pembayaran] ?? '#6b7280' }};">
                                    <span class="text-white fw-bold">{{ $bankLabels[$pembayaran->metode_pembayaran] ?? 'BANK' }}</span>
                                </div>
                            </div>
                            <div class="col">
                                <small class="text-muted d-block">Nomor Rekening</small>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold fs-4 me-3" id="rekening">{{ $bankAccount }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="copyRekening()">
                                        <i class="bi bi-clipboard"></i> Salin
                                    </button>
                                </div>
                                <small class="text-muted">a.n. {{ $bankAccountName }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="amount-details p-4 rounded-3" style="background: linear-gradient(135deg, #f97316, #ea580c);">
                        <div class="row align-items-center text-white">
                            <div class="col">
                                <small class="d-block opacity-75">Jumlah yang harus ditransfer</small>
                                <span class="fw-bold fs-3" id="jumlah">Rp {{ number_format($pembayaran->total_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-light btn-sm" onclick="copyJumlah()">
                                    <i class="bi bi-clipboard"></i> Salin
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Bukti Transfer -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-cloud-upload me-2" style="color: #f97316;"></i>Upload Bukti Pembayaran
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('checkout.uploadBukti', $pembayaran->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if($pembayaran->bukti_pembayaran)
                            <div class="alert alert-success mb-4">
                                <i class="bi bi-check-circle me-2"></i>
                                Bukti pembayaran sudah diupload. Menunggu verifikasi admin.
                            </div>
                            <div class="text-center mb-4">
                                <img src="{{ asset('storage/bukti-pembayaran/' . $pembayaran->bukti_pembayaran) }}"
                                     alt="Bukti Pembayaran" class="img-fluid rounded" style="max-height: 300px;">
                            </div>
                        @endif

                        <div class="upload-area p-4 rounded-3 text-center mb-4" id="uploadArea"
                             style="border: 2px dashed #e2e8f0; background: #f8fafc; cursor: pointer;">
                            <input type="file" name="bukti_pembayaran" id="buktiInput" accept="image/*"
                                   class="d-none" onchange="previewImage(this)">
                            <div id="uploadPlaceholder">
                                <i class="bi bi-cloud-arrow-up mb-3" style="font-size: 48px; color: #94a3b8;"></i>
                                <p class="mb-1 fw-semibold">Klik atau seret file ke sini</p>
                                <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
                            </div>
                            <div id="uploadPreview" class="d-none">
                                <img id="previewImg" src="" alt="Preview" class="img-fluid rounded mb-3" style="max-height: 200px;">
                                <p class="mb-0 small text-muted" id="fileName"></p>
                            </div>
                        </div>

                        @error('bukti_pembayaran')
                            <div class="alert alert-danger py-2 mb-3">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn w-100 py-3"
                                style="background: linear-gradient(135deg, #f97316, #ea580c); color: white; font-weight: 600;">
                            <i class="bi bi-send me-2"></i>Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-3 justify-content-center">
                <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-list-ul me-2"></i>Lihat Pesanan Saya
                </a>
                <a href="{{ route('katalog.index') }}" class="btn px-4" style="background: #1e293b; color: white;">
                    <i class="bi bi-arrow-left me-2"></i>Kembali Belanja
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .bank-icon-lg {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .upload-area {
        transition: all 0.3s ease;
    }

    .upload-area:hover, .upload-area.dragover {
        border-color: #f97316;
        background: #fff7ed;
    }

    .success-icon {
        animation: bounce 1s ease-in-out;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-20px);
        }
        60% {
            transform: translateY(-10px);
        }
    }
</style>

<script>
    // Upload area click
    document.getElementById('uploadArea').addEventListener('click', function() {
        document.getElementById('buktiInput').click();
    });

    // Drag and drop
    const uploadArea = document.getElementById('uploadArea');

    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('buktiInput').files = files;
            previewImage(document.getElementById('buktiInput'));
        }
    });

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('fileName').textContent = input.files[0].name;
                document.getElementById('uploadPlaceholder').classList.add('d-none');
                document.getElementById('uploadPreview').classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function copyRekening() {
        const rekening = document.getElementById('rekening').textContent.trim();
        navigator.clipboard.writeText(rekening);
        alert('Nomor rekening berhasil disalin!');
    }

    function copyJumlah() {
        const jumlah = '{{ $pembayaran->total_amount }}';
        navigator.clipboard.writeText(jumlah);
        alert('Jumlah pembayaran berhasil disalin!');
    }
</script>
@endsection
