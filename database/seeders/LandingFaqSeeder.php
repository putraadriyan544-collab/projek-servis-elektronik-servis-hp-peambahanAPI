<?php

namespace Database\Seeders;

use App\Models\LandingFaq;
use Illuminate\Database\Seeder;

class LandingFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'pertanyaan' => 'Apakah diagnosa awal dikenakan biaya?',
                'jawaban' => 'Pengecekan awal dilakukan terlebih dahulu untuk mengetahui sumber kerusakan dan estimasi biaya sebelum Anda menyetujui perbaikan.',
            ],
            [
                'pertanyaan' => 'Berapa lama proses perbaikan berlangsung?',
                'jawaban' => 'Penggantian baterai atau LCD umumnya dapat ditunggu di hari yang sama, sedangkan kerusakan mainboard memerlukan waktu pengecekan lebih lanjut.',
            ],
            [
                'pertanyaan' => 'Apakah data di smartphone saya tetap aman?',
                'jawaban' => 'Kami menjaga kerahasiaan data pelanggan dan tidak menghapus data pada perbaikan perangkat keras, kecuali diperlukan reset sistem dengan izin Anda.',
            ],
            [
                'pertanyaan' => 'Bagaimana ketentuan garansi servis?',
                'jawaban' => 'Garansi berlaku sesuai jenis layanan pada nota resmi dan mencakup kendala komponen yang diganti selama segel tetap utuh.',
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengecek status servis secara online?',
                'jawaban' => 'Masukkan kode servis yang tertera pada bukti penerimaan di kotak Cek Status Servis pada halaman ini untuk melihat tahap terkini.',
            ],
            [
                'pertanyaan' => 'Apakah bisa konsultasi sebelum datang ke lokasi?',
                'jawaban' => 'Tentu, Anda dapat menghubungi tim kami melalui tombol WhatsApp untuk menyampaikan keluhan dan menanyakan perkiraan penanganan.',
            ],
        ];

        foreach ($faqs as $faq) {
            LandingFaq::query()->firstOrCreate(
                ['pertanyaan' => $faq['pertanyaan']],
                ['jawaban' => $faq['jawaban']],
            );
        }
    }
}
