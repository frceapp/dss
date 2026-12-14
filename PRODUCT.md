# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel 11 (PHP 8.3 Laragon), Blade templates, vanilla CSS/JS (tanpa dependensi build Node/Vite saat dijalankan di komputer lain), localhost MySQL 8.0 (`127.0.0.1`, username `root`, tanpa password) dengan arsitektur migrasi lintas database (MySQL, PostgreSQL, Oracle) serta ekspor/impor data JSON portabel.

## Users

Mahasiswa, peneliti, atau analis IT yang menyusun, mendemonstrasikan, dan mengevaluasi Sistem Pendukung Keputusan (SPK) metode TOPSIS secara cepat tanpa hambatan login wajib.

## Product Purpose

Menyediakan aplikasi web CRUD Laravel untuk Sistem Pendukung Keputusan (SPK) metode TOPSIS yang mudah dipahami, memungkinkan pengguna mengelola kriteria, bobot, rubrik skoring, dan alternatif secara dinamis lalu meninjau seluruh perhitungan 7 langkah hingga peringkat rekomendasi akhir secara otomatis.

## Positioning

Memadukan input data riil terstruktur (seperti biaya sewa, kapasitas vCPU/RAM, SLA, latensi, penyimpanan NVMe, dan waktu respon tiket) dengan konversi skor otomatis skala 1–5 yang bebas kesalahan pembalikan ganda Cost/Benefit, transparansi penuh seluruh langkah perhitungan TOPSIS, serta portabilitas penuh saat dipindah ke PostgreSQL atau Oracle di komputer lain.

## Operating Context

- Data awal diambil dari `Perhitungan_DSS_TOPSIS_Alim_Pradana.xlsx` (SPK Pemilihan Penyedia Layanan Cloud Server Infrastructure metode TOPSIS; metadata penulis di file: Alim Pradana, NIM 241210009, Kelas 22D26).
- Berjalan secara lokal di Windows menggunakan Laragon (PHP 8.3.31, Composer 2.4.1, MySQL 8.0.30, host `127.0.0.1`, user `root`, password kosong).
- Proyek dirancang agar mudah dipindahkan ke komputer lain dan diganti driver databasenya menjadi PostgreSQL atau Oracle (`yajra/laravel-oci8`).

## Capabilities and Constraints

- **CRUD Penuh Dinamis & Multi-Studi Kasus**:
  - Kelola Studi Kasus (`CLOUD-TOPSIS` bawaan Excel dan dataset dummy kedua `LAPTOP-DEV`), beralih studi aktif, membuat studi baru (kosong atau salin kriteria), menyunting, atau menghapus studi.
  - Kelola Kriteria (`C1..Cn`): kode, nama, jenis atribut (`Cost` atau `Benefit`), bobot (`Wj`) dengan pemeriksaan total bobot = `1.00` (100%) serta tombol normalisasi otomatis, satuan pengukuran, dan keterangan arah penilaian.
  - Kelola Rubrik / Parameter Skoring (Skala 1–5) per kriteria, mendukung aturan konversi otomatis nilai riil ke skor 1–5 maupun input skor langsung untuk kriteria baru.
  - Kelola Alternatif (`A1..An`) beserta nilai riil dan skor penilaian tiap kriteria.
- **Mesin Perhitungan TOPSIS 7 Langkah**:
  1. Matriks Keputusan (`X`) & konversi nilai riil ke skor 1–5.
  2. Kuadrat elemen & pembagi normalisasi `sqrt(sum(Xij^2))`.
  3. Matriks Ternormalisasi (`R`).
  4. Matriks Ternormalisasi Terbobot (`Y`).
  5. Solusi Ideal Positif (`A+`) & Negatif (`A-`) sesuai atribut `Benefit`/`Cost`.
  6. Jarak Solusi Ideal (`Di+` & `Di-`).
  7. Nilai Preferensi (`Vi`) & Peringkat Rekomendasi beserta ringkasan kesimpulan otomatis.
- **Portabilitas Lintas Database & Cadangan Data (Tanpa Penyebutan Engine di UI)**:
  - Skema migrasi memakai tipe data netral Laravel Schema Builder (tanpa `ENUM` khusus MySQL, tanpa sintaks SQL mentah vendor, nama tabel dan kolom <= 28 karakter demi kompatibilitas Oracle dan PostgreSQL).
  - Semua agregasi dan kalkulasi dilakukan secara portabel via Eloquent/PHP tanpa fungsi SQL khusus vendor.
  - Fitur Backup & Pulihkan Data (`/backup`): Ekspor/Impor JSON berbasis kode alami, ekspor skrip SQL data, ekspor peringkat CSV, serta pulihkan data bawaan—tanpa menampilkan istilah database teknis di antarmuka pengguna.
- **Akses**: Tanpa login wajib; pengguna langsung masuk ke workspace aplikasi.
- **Referensi Tampilan Pinned**: Mengikuti pola desain dan pengelompokan menu dari referensi pengguna (`http://127.0.0.1:8090/`): latar krim hangat (`#FAF8F3`), sidebar teal klinis gelap (`#0F3D3E`) dengan 3 grup menu (`Analisis & Simulasi`, `Kelola Data Master`, `Referensi & Cadangan`), panel berbatas garis tipis (`#E4E0D5`), dan aksen teal `#0F5C5E`.

## Evidence on Hand

- `Perhitungan_DSS_TOPSIS_Alim_Pradana.xlsx` berisi:
  - 6 kriteria (`C1` Biaya Sewa Bulanan 0.25 Cost, `C2` Kapasitas RAM dan vCPU 0.20 Benefit, `C3` Jaminan SLA Uptime 0.20 Benefit, `C4` Latensi Jaringan 0.15 Cost, `C5` Kapasitas Penyimpanan NVMe 0.10 Benefit, `C6` Respon Penanganan Tiket Gangguan 0.10 Cost).
  - Tabel parameter rentang skoring 1–5 untuk keenam kriteria.
  - 6 alternatif penyedia Cloud Server (`A1` DigitalOcean Droplet SG, `A2` Vultr High Frequency SG, `A3` Linode / Akamai SG, `A4` Biznet Gio NEO Lite ID, `A5` AWS Lightsail SG, `A6` IDCloudHost Cloud VPS ID), dengan hasil Peringkat 1 pada data awal: `A2` Vultr (`Vi = 0.6236` / `62.36%`).
- Belum ada data studi kasus kedua atau riwayat pengguna lain di repo; studi kasus tambahan hanya muncul bila dibuat pengguna melalui antarmuka CRUD atau impor JSON.

## Product Principles

1. **Pahami Sekali Lihat**: Setiap angka peringkat dan bobot harus mudah dibaca orang awam maupun penguji akademik tanpa menyembunyikan rumus TOPSIS di balik kotak hitam.
2. **Data Aman & Konsisten**: Perubahan pada kriteria, bobot, atau alternatif selalu memberi umpan balik jelas (misalnya status validasi total bobot = 100% dan konsistensi arah Cost/Benefit).
3. **CRUD Tanpa Friksi**: Tambah, ubah, dan hapus kriteria, rubrik skor, maupun alternatif dilakukan dengan alur jelas, label bahasa Indonesia yang alami, dan konfirmasi aman.
4. **Portabel Sejak Skema Pertama**: Tidak mengunci kode pada MySQL—struktur tabel, tipe data, seed, dan ekspor/impor JSON siap dipindah ke PostgreSQL atau Oracle kapan saja.
