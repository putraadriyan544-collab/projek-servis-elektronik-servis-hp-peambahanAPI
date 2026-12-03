# Entity Relationship Diagram (ERD) & Desain Database HidayahService

Dokumen ini disusun berdasarkan [alur-bisnis.md](alur-bisnis.md), [aturan-project.md](aturan-project.md), serta pemeriksaan migration yang sudah ada (Laravel, Breeze, dan Spatie Laravel Permission).

---

## 1. Diagram ERD (Mermaid)

```mermaid
erDiagram
    users ||--o{ model_has_roles : "memiliki role (Spatie)"
    roles ||--o{ model_has_roles : "diberikan ke"
    roles ||--o{ role_has_permissions : "memiliki"
    permissions ||--o{ role_has_permissions : "diberikan ke"

    platforms ||--o{ merks : "memiliki"
    merks ||--o{ tipe_hps : "memiliki"

    spareparts ||--o{ sparepart_tipe_hp : "cocok dengan"
    tipe_hps ||--o{ sparepart_tipe_hp : "memakai"

    users ||--o{ servis : "sebagai pelanggan"
    users ||--o{ servis : "sebagai teknisi"
    users ||--o{ servis : "sebagai admin penerima"
    tipe_hps ||--o{ servis : "unit yang diservis"

    servis ||--o{ pengajuan_part_tambahans : "memiliki pengajuan"
    users ||--o{ pengajuan_part_tambahans : "diajukan teknisi"

    servis ||--o{ servis_parts : "membutuhkan"
    spareparts ||--o{ servis_parts : "digunakan pada"
    pengajuan_part_tambahans ||--o{ servis_parts : "memuat part tambahan"

    servis ||--o{ pembayarans : "memiliki transaksi"
    users ||--o{ pembayarans : "dicatat oleh admin"

    servis ||--o{ laporan_kerusakans : "memiliki insiden"
    servis_parts ||--o{ laporan_kerusakans : "part terkait"
    spareparts ||--o{ laporan_kerusakans : "part rusak (1 jenis)"
    users ||--o{ laporan_kerusakans : "dilaporkan teknisi"

    servis ||--o{ qc_riwayats : "riwayat pemeriksaan QC"
    users ||--o{ qc_riwayats : "diperiksa teknisi"

    servis ||--o{ servis_tahap_logs : "riwayat tahap"
    users ||--o{ servis_tahap_logs : "diubah oleh"

    spareparts ||--o{ mutasi_stoks : "riwayat stok"
    servis ||--o{ mutasi_stoks : "terkait servis"
    users ||--o{ mutasi_stoks : "dicatat oleh"

    users ||--o{ pengaturan_persentases : "diperbarui oleh"
```

---

## 2. Daftar Tabel

### A. Tabel yang Sudah Ada (Laravel, Breeze, Spatie)

1. **`users`** *(sudah ada, ditambah kolom di Tahap selanjutnya untuk teknisi)*
   - Kolom existing:
     - `id` (`bigint unsigned`, PK, auto increment)
     - `name` (`varchar(255)`, not null)
     - `email` (`varchar(255)`, not null, `unique`)
     - `whatsapp` (`varchar(30)`, nullable, `index`) — wajib saat register/buat pelanggan
     - `email_verified_at` (`timestamp`, nullable)
     - `password` (`varchar(255)`, not null)
     - `must_change_password` (`boolean`, default `false`)
     - `is_active` (`boolean`, default `true`) — status aktif/nonaktif akun (nonaktif tidak bisa login dan tidak muncul di penerimaan unit)
     - `remember_token` (`varchar(100)`, nullable)
     - `created_at`, `updated_at` (`timestamp`, nullable)
   - Kolom tambahan yang direncanakan (migration baru):
     - `jabatan` (`varchar(20)`, nullable, `index`) — khusus teknisi (`junior`, `senior`, `master`)
     - `sisa_potongan` (`integer unsigned`, not null, default `0`) — saldo sisa potongan komisi teknisi (integer rupiah)
2. **`sessions`**, **`password_reset_tokens`**, **`cache`**, **`cache_locks`**, **`jobs`**, **`job_batches`**, **`failed_jobs`** *(bawaan Laravel)*
3. **`roles`**, **`permissions`**, **`model_has_roles`**, **`model_has_permissions`**, **`role_has_permissions`** *(bawaan Spatie Laravel Permission v8)*

---

### B. Tabel Domain Bisnis (Akan Dibuat Bertahap)

#### 1. `pengaturan_persentases`
- `id`: `bigint unsigned`, PK
- `persentase_jasa`: `tinyint unsigned`, not null, default `35`
- `komisi_teknisi`: `tinyint unsigned`, not null, default `75`
- `komisi_layanan`: `tinyint unsigned`, not null, default `25`
- `kr_teknisi`: `tinyint unsigned`, not null, default `20`
- `kr_layanan`: `tinyint unsigned`, not null, default `80`
- `kb_teknisi`: `tinyint unsigned`, not null, default `50`
- `kb_layanan`: `tinyint unsigned`, not null, default `50`
- `kk_teknisi`: `tinyint unsigned`, not null, default `0`
- `kk_layanan`: `tinyint unsigned`, not null, default `100`
- `updated_by`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
- `created_at`, `updated_at`: `timestamp`, nullable

#### 2. `platforms`
- `id`: `bigint unsigned`, PK
- `nama`: `varchar(50)`, not null, `unique` (`Android`, `iOS`)
- `created_at`, `updated_at`: `timestamp`, nullable

#### 3. `merks`
- `id`: `bigint unsigned`, PK
- `platform_id`: `bigint unsigned`, not null, FK → `platforms.id` (`restrictOnDelete`)
- `nama`: `varchar(100)`, not null
- `is_active`: `boolean`, not null, default `true`, `index`
- `created_at`, `updated_at`: `timestamp`, nullable
- Unique: `['platform_id', 'nama']`

#### 4. `tipe_hps`
- `id`: `bigint unsigned`, PK
- `merk_id`: `bigint unsigned`, not null, FK → `merks.id` (`restrictOnDelete`)
- `nama`: `varchar(120)`, not null
- `created_at`, `updated_at`: `timestamp`, nullable
- Unique: `['merk_id', 'nama']`

#### 5. `spareparts`
- `id`: `bigint unsigned`, PK
- `nama`: `varchar(150)`, not null, `index`
- `harga_beli`: `integer unsigned`, not null *(integer rupiah)*
- `harga_jual`: `integer unsigned`, not null *(integer rupiah)*
- `stok`: `integer unsigned`, not null, default `0`
- `stok_minimum`: `integer unsigned`, not null, default `2`
- `deleted_at`: `timestamp`, nullable *(SoftDeletes)*
- `created_at`, `updated_at`: `timestamp`, nullable

#### 6. `sparepart_tipe_hp` *(pivot)*
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`cascadeOnDelete`)
- `tipe_hp_id`: `bigint unsigned`, not null, FK → `tipe_hps.id` (`cascadeOnDelete`)
- Primary Key: `['sparepart_id', 'tipe_hp_id']`

#### 7. `servis`
- `id`: `bigint unsigned`, PK
- `kode_service`: `varchar(30)`, not null, `unique` *(tidak pernah dipakai ulang meski soft deleted)*
- `pelanggan_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `admin_penerima_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `tipe_hp_id`: `bigint unsigned`, not null, FK → `tipe_hps.id` (`restrictOnDelete`)
- `kategori`: `varchar(20)`, not null *(`ringan` | `berat`)*
- `keluhan`: `text`, not null
- `kondisi_awal`: `text`, not null
- `foto_awal_path`: `varchar(255)`, nullable *(opsional)*
- `catatan_admin`: `text`, nullable
- `estimasi_diagnosa_at`: `date`, not null
- `estimasi_perbaikan_at`: `date`, not null
- `estimasi_nominal`: `varchar(120)`, nullable *(teks estimasi awal)*
- `tahap`: `varchar(30)`, not null, `index` *(`diagnosa`, `persetujuan`, `perbaikan`, `qc`, `penyerahan`, `selesai`, `batal`)*
- `status_pembayaran`: `varchar(30)`, not null, default `belum_dibayar`, `index` *(`belum_dibayar`, `dp`, `lunas`)*
- `sedang_part_tambahan`: `boolean`, not null, default `false` *(menandai siklus Diagnosa/Persetujuan untuk part tambahan agar batal saat Diagnosa pertama tidak berlaku)*
- **Diagnosa & Garansi:**
  - `deskripsi_diagnosa`: `text`, nullable
  - `foto_diagnosa_paths`: `json`, nullable *(menyimpan 0..N path foto hasil diagnosa tanpa tabel baru)*
  - `wajib_dp`: `boolean`, not null, default `false`
  - `nominal_dp`: `integer unsigned`, not null, default `0` *(jika `wajib_dp = true`: `> 0` dan `<= total_part + jasa`)*
  - `ada_biaya_diagnosa`: `boolean`, not null, default `false`
  - `biaya_diagnosa`: `integer unsigned`, not null, default `0`
  - `garansi_nilai`: `smallint unsigned`, nullable
  - `garansi_satuan`: `varchar(10)`, nullable *(`hari` | `bulan`)*
  - `garansi_mulai_at`: `timestamp`, nullable *(dihitung sejak unit diserahkan)*
- **Keputusan Awal & Pembatalan:**
  - `keputusan_admin`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
  - `keputusan_pelanggan`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
  - `diwakilkan_admin`: `boolean`, not null, default `false`
  - `alasan_batal`: `text`, nullable
  - `dibatalkan_oleh`: `varchar(20)`, nullable *(`admin` | `pelanggan`)*
- **Snapshot Persentase (disalin saat pembuatan servis):**
  - `persentase_jasa_snapshot`: `tinyint unsigned`, not null
  - `komisi_teknisi_snapshot`: `tinyint unsigned`, not null
  - `komisi_layanan_snapshot`: `tinyint unsigned`, not null
  - `kr_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kr_layanan_snapshot`: `tinyint unsigned`, not null
  - `kb_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kb_layanan_snapshot`: `tinyint unsigned`, not null
  - `kk_teknisi_snapshot`: `tinyint unsigned`, not null
  - `kk_layanan_snapshot`: `tinyint unsigned`, not null
- **Pembekuan Keuangan (integer rupiah):**
  - `total_part_jual`: `integer unsigned`, not null, default `0`
  - `total_part_modal`: `integer unsigned`, not null, default `0`
  - `biaya_jasa`: `integer unsigned`, not null, default `0`
  - `total_tagihan`: `integer unsigned`, not null, default `0`
  - `komisi_teknisi_bruto`: `integer unsigned`, not null, default `0`
  - `tanggungan_kerusakan_teknisi`: `integer unsigned`, not null, default `0`
  - `potongan_sisa_lama`: `integer unsigned`, not null, default `0`
  - `komisi_teknisi_diterima`: `integer unsigned`, not null, default `0`
  - `sisa_potongan_baru`: `integer unsigned`, not null, default `0`
  - `tanggungan_kerusakan_layanan`: `integer unsigned`, not null, default `0`
  - `hasil_layanan`: `integer`, not null, default `0` *(signed integer, dapat bernilai negatif/rugi)*
  - `keuangan_dibekukan_at`: `timestamp`, nullable
- **Hapus Struk (Soft Delete saat Diagnosa):**
  - `alasan_hapus`: `text`, nullable
  - `dihapus_oleh_id`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
  - `deleted_at`: `timestamp`, nullable *(SoftDeletes)*
  - `created_at`, `updated_at`: `timestamp`, nullable

#### 8. `pengajuan_part_tambahans`
Menyimpan tiap pengajuan part tambahan dari tahap Perbaikan agar persetujuan awal di `servis` tetap utuh dan tidak ada DP/biaya diagnosa tambahan.
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `alasan`: `text`, not null
- `keputusan_admin`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
- `keputusan_pelanggan`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `setuju`, `tolak`)*
- `diwakilkan_admin`: `boolean`, not null, default `false`
- `status`: `varchar(30)`, not null, default `diagnosa` *(`diagnosa`, `persetujuan`, `disetujui`, `ditolak_lanjut`, `dibatalkan_khusus`)*
- `alasan_batal`: `text`, nullable
- `created_at`, `updated_at`: `timestamp`, nullable

#### 9. `servis_parts`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `pengajuan_part_tambahan_id`: `bigint unsigned`, nullable, FK → `pengajuan_part_tambahans.id` (`nullOnDelete`), `index`
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`)
- `nama_part_snapshot`: `varchar(150)`, not null
- `harga_beli_snapshot`: `integer unsigned`, not null
- `harga_jual_snapshot`: `integer unsigned`, not null
- `jumlah`: `smallint unsigned`, not null, default `1`
- `is_tambahan`: `boolean`, not null, default `false`
- `status_persetujuan`: `varchar(20)`, not null, default `menunggu` *(`menunggu`, `disetujui`, `ditolak`)*
- `status_stok`: `varchar(30)`, not null, default `belum_dikeluarkan` *(`belum_dikeluarkan`, `sudah_dikeluarkan`, `dikembalikan` — tanpa nilai `rusak`; kerusakan dicatat hanya di `laporan_kerusakans`)*
- `created_at`, `updated_at`: `timestamp`, nullable

#### 10. `pembayarans`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `jenis`: `varchar(30)`, not null *(`dp`, `pelunasan`, `biaya_diagnosa`, `refund`)*
- `nominal`: `integer unsigned`, not null
- `metode`: `varchar(20)`, not null *(`tunai`, `qris`, `rekening`)*
- `dicatat_oleh_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `dibayar_at`: `timestamp`, not null
- `created_at`, `updated_at`: `timestamp`, nullable

#### 11. `laporan_kerusakans`
Satu laporan kerusakan hanya berisi 1 jenis sparepart (jumlah minimal 1) dengan kronologi, foto wajib, dan 1 label. Part lain dibuat laporan terpisah walaupun dari kejadian yang sama; satu servis boleh memiliki banyak laporan. Stok pengganti boleh dikeluarkan Admin sebelum laporan diberi label.
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `servis_part_id`: `bigint unsigned`, nullable, FK → `servis_parts.id` (`nullOnDelete`)
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`)
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`), `index`
- `jumlah`: `smallint unsigned`, not null, default `1` *(minimal 1)*
- `harga_beli_snapshot`: `integer unsigned`, not null *(memakai harga beli)*
- `total_kerugian_modal`: `integer unsigned`, not null *(hasil `jumlah × harga_beli_snapshot`)*
- `kronologi`: `text`, not null
- `foto_path`: `varchar(255)`, not null *(wajib)*
- `label`: `varchar(10)`, nullable *(`KR`, `KB`, `KK`)*
- `persen_teknisi_snapshot`: `tinyint unsigned`, nullable
- `persen_layanan_snapshot`: `tinyint unsigned`, nullable
- `nominal_teknisi`: `integer unsigned`, not null, default `0`
- `nominal_layanan`: `integer unsigned`, not null, default `0`
- `status_penggantian`: `varchar(30)`, not null, default `belum_dikeluarkan` *(`belum_dikeluarkan`, `sudah_dikeluarkan`)*
- `dilabeli_oleh_id`: `bigint unsigned`, nullable, FK → `users.id` (`nullOnDelete`)
- `dilabeli_at`: `timestamp`, nullable
- `created_at`, `updated_at`: `timestamp`, nullable

#### 12. `qc_riwayats`
Menyimpan riwayat tiap pemeriksaan QC (item checklist QC tidak disimpan di database).
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `teknisi_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `hasil`: `varchar(10)`, not null *(`lolos` | `gagal`)*
- `catatan`: `text`, nullable *(wajib diisi jika `hasil === 'gagal'`)*
- `diperiksa_at`: `timestamp`, not null
- `created_at`: `timestamp`, not null

#### 13. `servis_tahap_logs`
- `id`: `bigint unsigned`, PK
- `servis_id`: `bigint unsigned`, not null, FK → `servis.id` (`restrictOnDelete`), `index`
- `dari_tahap`: `varchar(30)`, nullable
- `ke_tahap`: `varchar(30)`, not null
- `user_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `created_at`: `timestamp`, not null

#### 14. `mutasi_stoks`
- `id`: `bigint unsigned`, PK
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`restrictOnDelete`), `index`
- `servis_id`: `bigint unsigned`, nullable, FK → `servis.id` (`nullOnDelete`) *(dibuat di Tahap 5 tanpa kolom ini; ditambahkan di Tahap 6 setelah `create_servis_table`)*
- `jenis`: `varchar(20)`, not null *(`masuk`, `keluar`, `kembali`, `koreksi` — catatan: `rusak` tidak dipakai untuk insiden servis karena stok sudah berkurang saat `keluar` part awal dan `keluar` part pengganti; kerusakan gudang di luar servis dapat dicatat lewat `koreksi`)*
- `jumlah`: `integer`, not null
- `stok_sebelum`: `integer unsigned`, not null
- `stok_sesudah`: `integer unsigned`, not null
- `user_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `text`, nullable
- `created_at`: `timestamp`, not null

#### 15. `riwayat_harga_spareparts`
- `id`: `bigint unsigned`, PK
- `sparepart_id`: `bigint unsigned`, not null, FK → `spareparts.id` (`cascadeOnDelete`)
- `harga_beli_lama`: `integer unsigned`, not null
- `harga_beli_baru`: `integer unsigned`, not null
- `harga_jual_lama`: `integer unsigned`, not null
- `harga_jual_baru`: `integer unsigned`, not null
- `user_id`: `bigint unsigned`, not null, FK → `users.id` (`restrictOnDelete`)
- `catatan`: `varchar(255)`, nullable
- `created_at`: `timestamp`, not null

---

## 3. Relasi Antar Tabel & Kardinalitas

- `platforms (1)` — `(N) merks`
- `merks (1)` — `(N) tipe_hps`
- `spareparts (M)` — `(N) tipe_hps` melalui `sparepart_tipe_hp`
- `users (1)` — `(N) servis` sebagai `pelanggan_id`, `teknisi_id`, `admin_penerima_id`
- `tipe_hps (1)` — `(N) servis`
- `servis (1)` — `(N) pengajuan_part_tambahans`
- `pengajuan_part_tambahans (1)` — `(N) servis_parts`
- `servis (1)` — `(N) servis_parts`
- `spareparts (1)` — `(N) servis_parts`
- `servis (1)` — `(N) pembayarans`
- `servis (1)` — `(N) laporan_kerusakans`
- `servis_parts (1)` — `(N) laporan_kerusakans`
- `spareparts (1)` — `(N) laporan_kerusakans`
- `servis (1)` — `(N) qc_riwayats`
- `servis (1)` — `(N) servis_tahap_logs`
- `spareparts (1)` — `(N) mutasi_stoks`

---

## 4. Tabel Pencocokan Aturan Alur Bisnis

| Aturan Alur Bisnis | Disimpan / Ditegakkan Di |
| --- | --- |
| Role `admin`, `teknisi`, `pelanggan`; jabatan teknisi `Junior/Senior/Master` | Spatie `roles` + `model_has_roles`; kolom `users.jabatan` |
| Password sementara wajib diganti saat login pertama | `users.must_change_password` + Middleware `EnsurePasswordChanged` |
| Nomor WhatsApp wajib untuk akun pelanggan | `users.whatsapp` + Form Request |
| Kategori HP 3 tingkat; Merk bisa dinonaktifkan; penolakan penerimaan tidak disimpan | `platforms` → `merks.is_active` → `tipe_hps` |
| Tracking Cepat Guest hanya kode service & tahap | Query public hanya memilih `kode_service` & `tahap` |
| Diagnosa wajib minimal 1 sparepart; nominal DP wajib `> 0` & `<= total (part + jasa)` | Validasi Form Request & Service Diagnosa + `servis_parts` |
| Hapus struk (soft delete) hanya Admin saat Diagnosa pertama sebelum pernah sampai Persetujuan (termasuk jika pelanggan batal pada masa ini); ditolak jika kembali karena part tambahan | `servis.deleted_at`, `alasan_hapus`, `dihapus_oleh_id`, `ServisPolicy@softDeleteStruk`, cek ulang di `DiagnosaServisService` |
| Part tambahan diajukan Teknisi dengan alasan → Diagnosa → Persetujuan; persetujuan awal tetap tersimpan; tanpa DP/biaya diagnosa tambahan | `pengajuan_part_tambahans` + `servis_parts.pengajuan_part_tambahan_id` + `servis.sedang_part_tambahan` |
| Syarat masuk Perbaikan (DP diterima jika wajib + semua part sudah dikeluarkan) | Service dalam `DB::transaction` + `lockForUpdate` |
| Pelanggan tidak bisa batal setelah bayar DP | Pengecekan `servis.status_pembayaran !== 'dp'` & `pembayarans` |
| Satu laporan kerusakan hanya berisi 1 jenis sparepart (jumlah ≥ 1) dengan 1 label; part lain dibuat laporan terpisah; foto wajib | `laporan_kerusakans` (`sparepart_id`, `jumlah`, `label`, `kronologi`, `foto_path` not null) |
| Stok pengganti boleh keluar sebelum label; QC mensyaratkan semua laporan berlabel & stok pengganti sudah keluar; stok tidak dikurangi dua kali | `laporan_kerusakans.status_penggantian`, `laporan_kerusakans.label`, `mutasi_stoks` (`keluar` part awal + `keluar` part pengganti), tanpa status `rusak` di `servis_parts` |
| Riwayat QC (hasil, teknisi, waktu, catatan wajib jika gagal); checklist tidak disimpan | Tabel `qc_riwayats` + validasi Form Request |
| Pembulatan integer rupiah (0,5 ke atas) untuk jasa, komisi, dan kerusakan | Helper/Service perhitungan integer: jasa dibulatkan 0,5 ke atas; teknisi dihitung dulu, layanan = total − teknisi |
| Sisa potongan teknisi dibawa ke servis selesai berikutnya | `users.sisa_potongan` + `servis.potongan_sisa_lama` & `sisa_potongan_baru` |

---

## 5. Data yang Harus Disalin (Snapshot) & Riwayat yang Disimpan

1. **Snapshot Persentase (`servis`):** menyalin seluruh persentase dari `pengaturan_persentases` saat servis dibuat.
2. **Snapshot Part (`servis_parts`):** menyalin `nama_part_snapshot`, `harga_beli_snapshot`, dan `harga_jual_snapshot`.
3. **Snapshot Kerusakan (`laporan_kerusakans`):** menyalin `harga_beli_snapshot`, `persen_teknisi_snapshot`, dan `persen_layanan_snapshot`, serta membekukan `total_kerugian_modal`, `nominal_teknisi`, dan `nominal_layanan`.
4. **Pembekuan Keuangan (`servis`):** seluruh total part, jasa, tagihan, komisi, tanggungan kerusakan, sisa potongan, dan `hasil_layanan` dibekukan saat `selesai`.
5. **Riwayat Audit:** `pembayarans`, `qc_riwayats`, `servis_tahap_logs`, dan `mutasi_stoks`.

---

## 6. Daftar Model, Factory, dan Seeder yang Dibutuhkan

- **Models (`app/Models/`):** `User` *(ada)*, `PengaturanPersentase`, `Platform`, `Merk`, `TipeHp`, `Sparepart` (`SoftDeletes`), `Servis` (`SoftDeletes` + Enum casts), `PengajuanPartTambahan`, `ServisPart`, `Pembayaran`, `LaporanKerusakan`, `QcRiwayat`, `ServisTahapLog`, `MutasiStok`.
- **Factories (`database/factories/`):** `UserFactory` *(ada)*, `PlatformFactory`, `MerkFactory`, `TipeHpFactory`, `SparepartFactory`, `ServisFactory` (state per tahap), `PengajuanPartTambahanFactory`, `ServisPartFactory`, `PembayaranFactory`, `LaporanKerusakanFactory`, `QcRiwayatFactory`.
- **Seeders (`database/seeders/`):**
  - Wajib: `RolePermissionSeeder` *(ada)*, `AdminAwalSeeder` *(ada)*, `PengaturanPersentaseSeeder`, `PlatformSeeder`.
  - Demo (khusus lokal/testing): `DemoDataSeeder`.

---

## 7. Urutan Migration & Tahap Pembuatannya

1. **Tahap 1–3 *(Sudah Ada)*:** `users`, `cache`, `jobs`, `add_whatsapp_and_must_change_password_to_users_table`, `create_permission_tables`.
2. **Tahap 4B *(Hanya Dokumen)*:** Penyusunan `docs/erd.md` (tanpa migration).
3. **Tahap 5 (Master, Akun Teknisi, Pengaturan, & Mutasi Stok Awal):**
   - `add_jabatan_and_sisa_potongan_to_users_table`
   - `create_pengaturan_persentases_table`
   - `create_platforms_table`
   - `create_merks_table`
   - `create_tipe_hps_table`
   - `create_spareparts_table`
   - `create_sparepart_tipe_hp_table`
   - `create_mutasi_stoks_table` *(tanpa kolom `servis_id`)*
4. **Tahap 6 (Seluruh Tabel Servis & Relasi `mutasi_stoks.servis_id`):**
   - `create_servis_table`
   - `add_servis_id_to_mutasi_stoks_table` *(menambah `servis_id` nullable, FK → `servis.id`, `nullOnDelete`)*
   - `create_pengajuan_part_tambahans_table`
   - `create_servis_parts_table`
   - `create_servis_tahap_logs_table`
   - `create_pembayarans_table`
   - `create_laporan_kerusakans_table`
   - `create_qc_riwayats_table`
5. **Tahap 7 dan Seterusnya:** Memakai tabel-tabel di atas untuk implementasi fitur tiap tahap.

---

## 8. Hal yang Belum Jelas — Pertanyaan Terbuka

Seluruh 9 poin utama alur bisnis & struktur database sudah terkonfirmasi. Tidak ada hal ambigu yang tersisa untuk struktur ERD.
