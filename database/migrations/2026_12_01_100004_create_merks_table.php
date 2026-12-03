<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('platform_id')->constrained('platforms')->restrictOnDelete();
            $table->string('nama', 100);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['platform_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merks');
    }
};
