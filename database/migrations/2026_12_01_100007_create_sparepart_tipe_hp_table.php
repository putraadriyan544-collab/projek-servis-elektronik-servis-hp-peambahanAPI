<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart_tipe_hp', function (Blueprint $table) {
            $table->foreignId('sparepart_id')->constrained('spareparts')->cascadeOnDelete();
            $table->foreignId('tipe_hp_id')->constrained('tipe_hps')->cascadeOnDelete();

            $table->primary(['sparepart_id', 'tipe_hp_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart_tipe_hp');
    }
};
