<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_harga_spareparts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sparepart_id')->constrained('spareparts')->cascadeOnDelete();
            $table->unsignedInteger('harga_beli_lama');
            $table->unsignedInteger('harga_beli_baru');
            $table->unsignedInteger('harga_jual_lama');
            $table->unsignedInteger('harga_jual_baru');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_harga_spareparts');
    }
};
