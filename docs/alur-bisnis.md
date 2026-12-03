# Alur Bisnis Final HidayahService

Dec 1, 2026 · @iyan

## Peran dan fitur

| Peran | Fitur |
| --- | --- |
| Admin (pemilik toko) | Struk; manajemen akun (tambah pelanggan dan teknisi baru); pantauan stok; laporan keuntungan, kerugian, kerusakan, servis batal; label kerusakan; pengaturan persentase jasa, komisi, KR/KB/KK; CRUD kategori, merk, tipe HP; pembayaran |
| Teknisi (Junior, Senior, Master) | Diagnosa, perbaikan, QC; riwayat pengerjaan; laporan keuntungan, kerugian, kerusakan milik sendiri |
| Pelanggan | Persetujuan, status servis, riwayat servis |

Level teknisi diatur di manajemen akun. Admin bebas memilih teknisi sesuai kasus.

### Manajemen akun (Admin)

- **Tambah pelanggan baru:** bisa dari menu Manajemen Akun atau saat penerimaan servis. Pelanggan yang sudah punya akun cukup dipilih.
- **Tambah teknisi baru:** admin memilih jabatan Teknisi Junior, Teknisi Senior, atau Teknisi Master.

### Register dan login

- Semua peran masuk dengan **email dan password**. Username tidak dipakai.
- Register publik hanya untuk pelanggan: nama, email, password, konfirmasi password, dan nomor WhatsApp (wajib). Nomor WhatsApp juga wajib saat admin membuat akun pelanggan. Pendaftar otomatis menjadi **pelanggan** tanpa pilihan role. Percobaan pendaftaran dibatasi.
- Teknisi dibuat oleh admin. Admin tetap bisa membuat akun pelanggan, termasuk saat penerimaan; tanyakan dulu apakah pelanggan sudah punya akun.
- Email tidak diverifikasi. Sistem memeriksa format dan memastikan belum terpakai, tidak harus Gmail. Ini bukan login dengan Google.
- Pendaftar publik tidak wajib ganti password. Password sementara buatan admin wajib diganti.
- Reset password lewat email dimatikan; admin memberi password sementara.
- Mendaftar tidak otomatis membuat servis.

### Merk HP

Merk HP bisa dinonaktifkan oleh admin.

### Halaman Guest: Tracking Cepat

Tanpa login, pengunjung cukup memasukkan kode service. Yang tampil hanya **kode service** dan **tahap perbaikan**.

## Alur tahapan

Urutan utama: Penerimaan → Proses Diagnosa → Persetujuan → Proses Perbaikan → Quality Control → Penyerahan Unit dan Perbaikan Selesai → Selesai.

&#91;embedded content: alur tahapan servis\]

Part tambahan mengembalikan servis ke Diagnosa. Pembatalan khusus saat Perbaikan dijelaskan di bagian part tambahan.

### 1. Penerimaan

1. Admin mengecek Platform (Android/iOS) → Merk → Tipe. HP boleh ditolak jika tipe tidak terdaftar atau sparepart tidak tersedia (penolakan saat penerimaan tidak disimpan di database).
2. Admin memilih akun pelanggan, atau membuatnya jika belum ada (email dan nomor WhatsApp wajib).
3. Admin mengisi keluhan, deskripsi dan kondisi HP, teknisi, catatan untuk teknisi, kategori ringan/berat, tanggal estimasi diagnosa dan perbaikan, serta estimasi nominal (teks). Foto kondisi awal boleh diunggah (opsional) dan bisa dilihat teknisi.
4. Admin mencetak struk awal: email, password sementara (hanya akun baru buatan admin; akun lain cukup email), kode service, kategori, dan semua estimasi. Kertasnya diberikan ke pelanggan. Di website, hanya admin yang bisa membuka dan mencetak struk ini. Pelanggan boleh melihat tanggal estimasi.

### 2. Proses Diagnosa

Teknisi wajib mengisi minimal 1 sparepart, jumlah (harga jual), deskripsi jujur, kebutuhan penggantian, foto, DP (wajib/tidak; jika wajib, nominal diisi teknisi lebih dari 0 dan tidak melebihi total tagihan part + jasa), biaya diagnosa (ada/tidak, dan nominal), serta estimasi garansi. Tidak ada opsi "Tidak Membutuhkan Part". Tombol **Konfirmasi Diagnosa** memindahkan servis ke Persetujuan.

**Hapus struk (soft delete):**

- Hanya admin yang bisa menghapus, dan hanya saat **Diagnosa pertama** (sebelum pernah sampai Persetujuan). Jika pelanggan minta batal pada masa ini, admin memakai Hapus Struk.
- Servis yang kembali ke Diagnosa karena part tambahan **tidak bisa dihapus** (hanya bisa batal sesuai aturan pembatalan khusus atau lanjut).
- Ada konfirmasi sebelum hapus, dan alasan wajib diisi.
- Struk hilang dari tampilan admin, teknisi, pelanggan, dan tracking Guest, tetapi datanya tetap tersimpan.
- Tidak masuk laporan keuangan atau laporan servis batal.
- Akun pelanggan tidak ikut terhapus, dan kode service tidak dipakai ulang.

### 3. Persetujuan

| Admin | Pelanggan | Hasil |
| --- | --- | --- |
| Belum memutuskan | Apa pun | Menunggu; tidak ada perintah membayar DP atau biaya diagnosa |
| Menolak | Apa pun | Perbaikan Batal |
| Setuju | Belum memutuskan | Menunggu pelanggan |
| Setuju | Menolak | Perbaikan Batal; biaya diagnosa dibayar jika ada |
| Setuju | Setuju | Lanjut ke syarat perbaikan |

- Syarat masuk perbaikan: DP diterima (jika wajib) dan semua sparepart berstatus **Sudah Dikeluarkan**. Admin lalu memindahkan tahap.
- Admin mencatat nominal, metode (tunai/QRIS/rekening), dan struk terkait, lalu mengubah status menjadi **DP**. Tanpa DP, status tetap **Belum Dibayar** dan tidak perlu cetak struk.
- Stok habis: tetap di Persetujuan dengan keterangan **Menunggu Sparepart**.
- Admin boleh mewakili pelanggan hanya jika pelanggan tidak bisa menyetujui di website. Keterangan **Diwakilkan Admin** selalu tampil.
- Admin tetap bisa membatalkan walau pelanggan sudah setuju. DP dikembalikan penuh.
- Sebelum membayar DP, pelanggan mendapat peringatan tentang aturan pembatalan.

### Pembatalan di Persetujuan

| Pembatal | Tagihan | Laporan |
| --- | --- | --- |
| Pelanggan, ada biaya diagnosa | Biaya diagnosa; Lunas setelah dibayar | Servis batal dan keuangan |
| Pelanggan, tanpa biaya | Rp0; otomatis Lunas | Servis batal saja |
| Admin | Rp0; uang yang sudah masuk dikembalikan | Tidak masuk keuntungan/kerugian |

Struk batal berisi nama pelanggan, kode service, keluhan, kondisi unit, sparepart dan harga saat diagnosa, keputusan, serta biaya diagnosa (Rp0 jika tidak ada). Struk persetujuan juga bisa dicetak untuk keperluan pembatalan.

### 4. Proses Perbaikan

- Pembatalan tidak diperbolehkan, kecuali satu kondisi di bagian part tambahan.
- Jika stok habis, tahap tetap Proses Perbaikan.
- Stok pengganti kerusakan boleh dikeluarkan Admin sebelum laporan diberi label.
- Teknisi pindah ke QC setelah semua laporan kerusakan (jika ada) diberi label dan part penggantinya dikeluarkan.

### 5. Quality Control

Teknisi yang sama mengecek fungsi dengan sungguh-sungguh. Sistem menyimpan riwayat tiap pemeriksaan QC (hasil, teknisi, waktu, dan catatan yang wajib diisi jika gagal). Gagal: kembali ke Proses Perbaikan. Lolos: ke Penyerahan Unit.

### 6. Penyerahan Unit sampai Selesai

Teknisi tidak bisa lagi mengganti tahap. Admin mencatat nominal dan metode pembayaran, mengubah status menjadi **Lunas**, lalu memindahkan tahap ke **Selesai**. Hasil keuangan disimpan dan dibekukan.

## Hak lihat per tahap

**Info dasar** = kode service, platform, merk, tipe, dan tahap.

| Tahap | Pelanggan | Teknisi | Admin (tampilan struk) |
| --- | --- | --- | --- |
| Diagnosa | Info dasar, status Belum Dibayar, tanggal estimasi | Kode, keluhan, kondisi unit, foto, catatan admin | Kode, tahap, status Belum Dibayar |
| Persetujuan | Info dasar, part dan harga, DP, biaya diagnosa, garansi | Info dasar, part dan harga, status stok, DP, keputusan kedua pihak | Info dasar, part dan harga, DP, biaya diagnosa, garansi, keputusan |
| Perbaikan | Info dasar, part dan harga, DP, status bayar | Info dasar, part dan harga, laporan sendiri | Info dasar, part dan harga, stok, laporan kerusakan |
| QC | Info dasar, part dan harga, DP, status bayar | Info dasar dan pengecekan fungsi | Info dasar, part dan harga, laporan kerusakan |
| Penyerahan | Info dasar, part dan harga, jasa, total, DP, sisa bayar | Hanya melihat; tidak bisa ganti tahap | Total, DP, sisa bayar, form pembayaran |
| Selesai | Riwayat servis | Riwayat, komisi, kerugian sendiri | Seluruh laporan servis |

Struk awal tetap bisa dibuka admin. Teknisi hanya melihat harga beli pada laporan kerusakannya sendiri dan tidak melihat laporan teknisi lain.

## Stok, part tambahan, dan kerusakan

### Stok

Admin menekan **Keluarkan Stok** pada daftar part. **Kembalikan Stok** dipakai jika part batal digunakan dan masih layak. Barang rusak tidak kembali ke stok siap jual.

### Part tambahan

Diusahakan tidak terjadi. Di tahap Perbaikan, Teknisi mengajukan part tambahan beserta alasan, sehingga servis kembali ke Diagnosa (part tambahan diisi di sana) lalu ke Persetujuan. Persetujuan awal tetap tersimpan; yang diputuskan hanya tambahannya, dan tidak ada DP atau biaya diagnosa tambahan. Jika ditolak, perbaikan lanjut sesuai persetujuan awal.

**Pengecualian:** jika HP tidak bisa diperbaiki tanpa part yang ditolak:

- Hanya admin yang bisa membatalkan, dan alasan wajib diisi.
- Pelanggan tidak membayar apa pun; DP dikembalikan.
- Part yang belum dipakai atau bisa dilepas, dan masih layak, kembali ke stok.
- Tidak ada pendapatan atau komisi.
- Kerugian barang rusak tetap dicatat dan dibagi sesuai label. Bagian teknisi menjadi sisa potongan.

### Laporan kerusakan

Satu laporan kerusakan hanya berisi 1 jenis sparepart (jumlah minimal 1), dengan kronologi, foto, dan 1 label. Part lain dibuat laporan terpisah, walaupun dari kejadian yang sama. Satu servis boleh punya banyak laporan. Nilainya memakai **harga beli**. Teknisi tidak bisa mencabut laporan yang sudah diberi label; admin masih bisa mengubah labelnya. Part pengganti tidak menambah tagihan pelanggan.

| Label (nilai awal, bisa diubah admin) | Teknisi | Layanan |
| --- | --- | --- |
| KR, Kelalaian Ringan | 20% | 80% |
| KB, Kelalaian Berat | 50% | 50% |
| KK, Kecelakaan Kerja | 0% | 100% |

### Garansi

Teknisi mengisi angka dalam hari atau bulan, tampil saat Persetujuan, dan dihitung sejak unit diserahkan. Klaim dilakukan di toko, tanpa pencatatan di website.

## Aturan uang dan laporan

Persentase jasa dan komisi sama untuk semua servis dan bisa diubah admin. Contoh memakai jasa 35% serta komisi teknisi 75% dan layanan 25%.

```latex
\text{Jasa} = \text{Total harga jual part disetujui} \times \text{Persentase jasa}
```

```latex
\text{Sisa bayar} = \text{Total part} + \text{Jasa} - \text{DP}
```

```latex
\text{Hasil layanan} = \text{Jual part} - \text{Modal part terpasang} + \text{Jasa layanan} - \text{Kerusakan layanan}
```

- Servis yang lanjut sampai selesai tidak dikenai biaya diagnosa.
- Jika pelanggan membatalkan, biaya diagnosa dibagi sesuai persentase komisi. Tidak ditambah jasa, tidak dikurangi kerugian atau sisa potongan teknisi.
- Uang disimpan sebagai integer rupiah; jasa dan pembagian persentase dibulatkan ke rupiah terdekat (0,5 ke atas) dengan perhitungan integer (bagian teknisi dihitung dulu; bagian layanan = total − bagian teknisi).

### Contoh servis selesai

Tiga part (LCD, tombol power, kamera): harga jual Rp570.000, modal Rp500.000. Masing-masing rusak sekali: LCD KB, tombol KR, kamera KK. Jasa 35% = Rp199.500, sehingga total tagihan Rp769.500.

| Teknisi | Nilai |
| --- | --- |
| Komisi 75% | Rp149.625 |
| Tanggungan kerusakan | −Rp147.000 |
| Diterima | Rp2.625 |

| Layanan | Nilai |
| --- | --- |
| Jual part − modal terpasang | Rp70.000 |
| Jasa 25% | Rp49.875 |
| Tanggungan kerusakan | −Rp353.000 |
| Hasil | −Rp233.125 (rugi) |

Hasil ini belum termasuk biaya operasional.

### Sisa potongan teknisi

Jika tanggungan melebihi komisi, teknisi menerima Rp0 dan selisihnya dipotong dari komisi servis selesai berikutnya.

| Servis | Sisa lama | Komisi − kerusakan baru | Diterima | Sisa baru |
| --- | --- | --- | --- | --- |
| 1 | Rp0 | Rp100.000 − Rp147.000 | Rp0 | Rp47.000 |
| 2 | Rp47.000 | Rp30.000 − Rp0 | Rp0 | Rp17.000 |
| 3 | Rp17.000 | Rp150.000 − Rp0 | Rp133.000 | Rp0 |

Pelunasan sisa potongan bukan kerugian baru dan bukan keuntungan baru layanan. Sepakati aturan ini secara tertulis dan cek kesesuaiannya dengan aturan ketenagakerjaan.

### Pencatatan laporan

- Servis selesai: simpan keuntungan dan kerugian layanan serta teknisi, lalu bekukan.
- Batal oleh pelanggan: pendapatan hanya dari biaya diagnosa yang dibayar.
- Batal oleh admin di Persetujuan: tidak masuk keuangan.

## Aturan tambahan

Poin yang dicentang sudah dikonfirmasi.

- [x] Pelanggan tidak bisa membatalkan setelah membayar DP, walaupun tahap belum masuk Perbaikan.
- [x] Perubahan persentase hanya berlaku untuk servis baru; harga dan persentase servis lama tetap.
- [x] Label kerusakan dikunci setelah status Selesai.
- [x] Password di struk bersifat sementara, wajib diganti saat login pertama, dan disimpan dalam bentuk hash.
- [x] Kategori HP memakai tiga tingkat: Platform (Android/iOS) → Merk → Tipe.

Beberapa isi tabel hak&#32;

lihat juga saya lengkapi sendiri, terutama tahap QC, Penyerahan, dan Selesai, serta tanggal estimasi pada tampilan pelanggan. Cek bagian itu sebelum dipakai.
