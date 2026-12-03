<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_hps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merk_id')->constrained('merks')->restrictOnDelete();
            $table->string('nama', 120);
            $table->timestamps();

            $table->unique(['merk_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipe_hps');
    }
};
