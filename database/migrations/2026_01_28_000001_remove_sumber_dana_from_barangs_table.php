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
        Schema::table('barangs', function (Blueprint $table) {
            if (Schema::hasColumn('barangs', 'sumber_dana')) {
                $table->dropColumn('sumber_dana');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->enum('sumber_dana', ['anggaran_pemerintah', 'swadaya', 'donatur'])
                ->default('anggaran_pemerintah')
                ->after('tanggal_pengadaan');
        });
    }
};
