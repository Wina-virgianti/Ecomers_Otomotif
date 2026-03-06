<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'nama_lengkap',
        'email',
        'telepon',
        'alamat',
        'total_amount',
        'metode_pembayaran',
        'bank_tujuan',
        'status',
        'status_pengiriman',
        'bukti_pembayaran',
        'items',
        'catatan',
    ];

    protected $casts = [
        'items' => 'array',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateOrderId(): string
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? ((int) substr($lastOrder->order_id, 4)) + 1 : 1;
        return 'ORD-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Pending</span>',
            'berhasil' => '<span class="badge bg-success"><i class="bi bi-check me-1"></i>Berhasil</span>',
            'gagal' => '<span class="badge bg-danger"><i class="bi bi-x me-1"></i>Gagal</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }

    public function getStatusPengirimanBadgeAttribute(): string
    {
        return match($this->status_pengiriman) {
            'pending' => '<span class="badge bg-secondary"><i class="bi bi-hourglass me-1"></i>Menunggu</span>',
            'dikemas' => '<span class="badge bg-warning text-dark"><i class="bi bi-box-seam me-1"></i>Dikemas</span>',
            'dikirim' => '<span class="badge bg-info"><i class="bi bi-truck me-1"></i>Dikirim</span>',
            'diterima' => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Diterima</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }

    public function getMetodePembayaranLabelAttribute(): string
    {
        return match($this->metode_pembayaran) {
            'transfer_bank' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'kartu_kredit' => 'Kartu Kredit',
            default => $this->metode_pembayaran,
        };
    }
}
