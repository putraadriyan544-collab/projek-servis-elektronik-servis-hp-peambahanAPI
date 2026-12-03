<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->foreignId('servis_id')->nullable()->after('sparepart_id')->constrained('servis')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('servis_id');
        });
    }
};
