<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_part_tambahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->foreignId('teknisi_id')->constrained('users')->restrictOnDelete();
            $table->text('alasan');
            $table->string('keputusan_admin', 20)->default('menunggu');
            $table->string('keputusan_pelanggan', 20)->default('menunggu');
            $table->boolean('diwakilkan_admin')->default(false);
            $table->string('status', 30)->default('diagnosa');
            $table->text('alasan_batal')->nullable();
            $table->timestamps();

            $table->index('servis_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_part_tambahans');
    }
};
