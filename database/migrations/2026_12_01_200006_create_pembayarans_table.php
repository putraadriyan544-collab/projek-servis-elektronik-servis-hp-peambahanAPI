<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->string('jenis', 30);
            $table->unsignedInteger('nominal');
            $table->string('metode', 20);
            $table->foreignId('dicatat_oleh_id')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('dibayar_at');
            $table->timestamps();

            $table->index('servis_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
