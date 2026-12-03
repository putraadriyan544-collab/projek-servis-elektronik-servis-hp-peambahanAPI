<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->foreignId('pengajuan_part_tambahan_id')->nullable()->constrained('pengajuan_part_tambahans')->nullOnDelete();
            $table->foreignId('sparepart_id')->constrained('spareparts')->restrictOnDelete();
            $table->string('nama_part_snapshot', 150);
            $table->unsignedInteger('harga_beli_snapshot');
            $table->unsignedInteger('harga_jual_snapshot');
            $table->unsignedSmallInteger('jumlah')->default(1);
            $table->boolean('is_tambahan')->default(false);
            $table->string('status_persetujuan', 20)->default('menunggu');
            $table->string('status_stok', 30)->default('belum_dikeluarkan');
            $table->timestamps();

            $table->index('servis_id');
            $table->index('pengajuan_part_tambahan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis_parts');
    }
};
