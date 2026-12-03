<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_persentases', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('persentase_jasa')->default(35);
            $table->unsignedTinyInteger('komisi_teknisi')->default(75);
            $table->unsignedTinyInteger('komisi_layanan')->default(25);
            $table->unsignedTinyInteger('kr_teknisi')->default(20);
            $table->unsignedTinyInteger('kr_layanan')->default(80);
            $table->unsignedTinyInteger('kb_teknisi')->default(50);
            $table->unsignedTinyInteger('kb_layanan')->default(50);
            $table->unsignedTinyInteger('kk_teknisi')->default(0);
            $table->unsignedTinyInteger('kk_layanan')->default(100);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_persentases');
    }
};
