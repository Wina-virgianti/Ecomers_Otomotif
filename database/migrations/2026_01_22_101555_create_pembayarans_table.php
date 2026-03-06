<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique(); // ORD-001, ORD-002, etc
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Customer info
            $table->string('nama_lengkap');
            $table->string('email');
            $table->string('telepon');
            $table->text('alamat');

            // Payment info
            $table->decimal('total_amount', 15, 2);
            $table->enum('metode_pembayaran', ['transfer_bca', 'transfer_bni', 'transfer_mandiri', 'transfer_bri']);
            $table->string('bank_tujuan')->nullable(); // BCA, BNI, Mandiri, dll
            $table->enum('status', ['pending', 'berhasil', 'gagal'])->default('pending');

            // Proof of payment
            $table->string('bukti_pembayaran')->nullable();

            // Order items (JSON)
            $table->json('items');

            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
