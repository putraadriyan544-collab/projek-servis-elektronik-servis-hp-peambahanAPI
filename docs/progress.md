# Progress Pengembangan HidayahService

| Tahap | Nama Tahap | Status |
| --- | --- | --- |
| Tahap 1 | Pemeriksaan project | Selesai |
| Tahap 2 | Breeze dan login | Selesai |
| Tahap 3 | Spatie dan hak akses | Selesai |
| Tahap 4 | Desain Stitch | Selesai |
| Tahap 4B | Rancangan ERD dan tabel | Selesai |
| Tahap 5 | Data utama | Selesai |
| Tahap 6 | Fondasi servis | Selesai |
| Tahap 7 | Penerimaan, struk, tracking | Selesai |
| Tahap 8 | Diagnosa | Selesai |
| Tahap 9 | Persetujuan, DP, stok, batal | Selesai |
| Tahap 10 | Perbaikan dan kerusakan | Selesai |
| Tahap 11 | QC, penyerahan, pembayaran | Selesai |
| Tahap 12 | Keuangan dan laporan | Selesai |
| Tahap 13 | REST API | Belum |
| Tahap 14 | Pemeriksaan akhir | Belum |

## Catatan Pekerjaan & Audit
- **Audit Tahap 1–4B:** Tahap 1 sampai 4B ditandai `Selesai` berdasarkan pemeriksaan file, route, Blade, dan persetujuan `docs/erd.md`. Pada audit terakhir, `php artisan test` dan `npm run build` tidak dijalankan ulang (terakhir lulus saat penyelesaian Tahap 4 Kelompok 4: 44 test lulus, Vite build sukses).

## Catatan Penyesuaian Desain
- **Tahap 8 (Proses Diagnosa):** Hapus opsi `"Tidak Membutuhkan Part"` (diagnosa wajib minimal 1 sparepart); Hapus Struk (soft delete) hanya saat Diagnosa pertama sebelum pernah sampai Persetujuan (tanpa tombol Batalkan Servis).
- **Tahap 10 (Part Tambahan):** Pengajuan part tambahan dipindahkan ke **Teknisi** (dengan alasan di Perbaikan → isi part di Diagnosa), dengan keputusan **Admin dan Pelanggan** (termasuk tampilan di sisi Pelanggan).
- **Laporan Kerusakan:** Tampilan 1 jenis sparepart per laporan kerusakan sudah sesuai desain saat ini.
