<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->foreignId('servis_part_id')->nullable()->constrained('servis_parts')->nullOnDelete();
            $table->foreignId('sparepart_id')->constrained('spareparts')->restrictOnDelete();
            $table->foreignId('teknisi_id')->constrained('users')->restrictOnDelete();
            $table->unsignedSmallInteger('jumlah')->default(1);
            $table->unsignedInteger('harga_beli_snapshot');
            $table->unsignedInteger('total_kerugian_modal');
            $table->text('kronologi');
            $table->string('foto_path', 255);
            $table->string('label', 10)->nullable();
            $table->unsignedTinyInteger('persen_teknisi_snapshot')->nullable();
            $table->unsignedTinyInteger('persen_layanan_snapshot')->nullable();
            $table->unsignedInteger('nominal_teknisi')->default(0);
            $table->unsignedInteger('nominal_layanan')->default(0);
            $table->string('status_penggantian', 30)->default('belum_dikeluarkan');
            $table->foreignId('dilabeli_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dilabeli_at')->nullable();
            $table->timestamps();

            $table->index('servis_id');
            $table->index('teknisi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};
