<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qc_riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->foreignId('teknisi_id')->constrained('users')->restrictOnDelete();
            $table->string('hasil', 10);
            $table->text('catatan')->nullable();
            $table->timestamp('diperiksa_at');
            $table->timestamp('created_at')->useCurrent();

            $table->index('servis_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qc_riwayats');
    }
};
