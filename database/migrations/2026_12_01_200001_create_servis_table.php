<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_service', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('teknisi_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('admin_penerima_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tipe_hp_id')->constrained('tipe_hps')->restrictOnDelete();

            $table->string('kategori', 20);
            $table->text('keluhan');
            $table->text('kondisi_awal');
            $table->string('foto_awal_path', 255)->nullable();
            $table->text('catatan_admin')->nullable();
            $table->date('estimasi_diagnosa_at');
            $table->date('estimasi_perbaikan_at');
            $table->string('estimasi_nominal', 120)->nullable();

            $table->string('tahap', 30)->index();
            $table->string('status_pembayaran', 30)->default('belum_dibayar')->index();
            $table->boolean('sedang_part_tambahan')->default(false);

            $table->text('deskripsi_diagnosa')->nullable();
            $table->json('foto_diagnosa_paths')->nullable();
            $table->boolean('wajib_dp')->default(false);
            $table->unsignedInteger('nominal_dp')->default(0);
            $table->boolean('ada_biaya_diagnosa')->default(false);
            $table->unsignedInteger('biaya_diagnosa')->default(0);
            $table->unsignedSmallInteger('garansi_nilai')->nullable();
            $table->string('garansi_satuan', 10)->nullable();
            $table->timestamp('garansi_mulai_at')->nullable();

            $table->string('keputusan_admin', 20)->default('menunggu');
            $table->string('keputusan_pelanggan', 20)->default('menunggu');
            $table->boolean('diwakilkan_admin')->default(false);
            $table->text('alasan_batal')->nullable();
            $table->string('dibatalkan_oleh', 20)->nullable();

            $table->unsignedTinyInteger('persentase_jasa_snapshot');
            $table->unsignedTinyInteger('komisi_teknisi_snapshot');
            $table->unsignedTinyInteger('komisi_layanan_snapshot');
            $table->unsignedTinyInteger('kr_teknisi_snapshot');
            $table->unsignedTinyInteger('kr_layanan_snapshot');
            $table->unsignedTinyInteger('kb_teknisi_snapshot');
            $table->unsignedTinyInteger('kb_layanan_snapshot');
            $table->unsignedTinyInteger('kk_teknisi_snapshot');
            $table->unsignedTinyInteger('kk_layanan_snapshot');

            $table->unsignedInteger('total_part_jual')->default(0);
            $table->unsignedInteger('total_part_modal')->default(0);
            $table->unsignedInteger('biaya_jasa')->default(0);
            $table->unsignedInteger('total_tagihan')->default(0);
            $table->unsignedInteger('komisi_teknisi_bruto')->default(0);
            $table->unsignedInteger('tanggungan_kerusakan_teknisi')->default(0);
            $table->unsignedInteger('potongan_sisa_lama')->default(0);
            $table->unsignedInteger('komisi_teknisi_diterima')->default(0);
            $table->unsignedInteger('sisa_potongan_baru')->default(0);
            $table->unsignedInteger('tanggungan_kerusakan_layanan')->default(0);
            $table->integer('hasil_layanan')->default(0);
            $table->timestamp('keuangan_dibekukan_at')->nullable();

            $table->text('alasan_hapus')->nullable();
            $table->foreignId('dihapus_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index('pelanggan_id');
            $table->index('teknisi_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis');
    }
};
