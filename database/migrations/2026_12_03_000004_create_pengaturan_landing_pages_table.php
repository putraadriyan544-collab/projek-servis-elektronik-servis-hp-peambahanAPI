<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_landing_pages', function (Blueprint $table) {
            $table->id();
            $table->string('instagram_url', 255)->nullable();
            $table->string('whatsapp_url', 255)->nullable();
            $table->string('nomor_telepon', 30)->nullable();
            $table->text('alamat_workshop')->nullable();
            $table->string('hari_buka', 20)->nullable();
            $table->string('jam_buka', 10)->nullable();
            $table->string('hari_tutup', 20)->nullable();
            $table->string('jam_tutup', 10)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_landing_pages');
    }
};
