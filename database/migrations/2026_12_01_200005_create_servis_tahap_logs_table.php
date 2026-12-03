<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis_tahap_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servis_id')->constrained('servis')->restrictOnDelete();
            $table->string('dari_tahap', 30)->nullable();
            $table->string('ke_tahap', 30);
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('servis_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis_tahap_logs');
    }
};
