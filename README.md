# SPK TOPSIS · Sistem Pendukung Keputusan (Laravel 11)

Aplikasi web CRUD Sistem Pendukung Keputusan (SPK) menggunakan metode **TOPSIS** (*Technique for Order of Preference by Similarity to Ideal Solution*) berbasis Laravel 11, Blade, dan CSS/JS ringan tanpa dependensi build Node/Vite.

## Fitur Utama

- **Ringkasan & Ranking (`/`)**: Papan kalibrasi 3 besar (`0.00–1.00`), validasi bobot `ΣWj = 1.00 (100%)`, komposisi kriteria `Cost` vs `Benefit`, dan rincian jarak solusi ideal (`Di+`, `Di-`) per alternatif.
- **Matriks 7 Langkah (`/calculations`)**: Penelusuran transparan langkah 1 s.d. 7 (`X`, pembagi normalisasi, `R`, `Y`, `A+`/`A-`, `Di+`/`Di-`, `Vi`), ekspor CSV, dan cetak laporan.
- **Studi Kasus (`/studies`)**: Mendukung banyak studi kasus sekaligus. Sudah tersedia dua studi bawaan:
  - `CLOUD-TOPSIS`: Pemilihan Penyedia Layanan Cloud Server Infrastructure (sesuai `Perhitungan_DSS_TOPSIS_Alim_Pradana.xlsx`).
  - `LAPTOP-DEV`: Dataset dummy Pemilihan Laptop Workstation Tim Engineering.
- **Kriteria & Bobot (`/criteria`)**: CRUD kriteria, ubah cepat bobot, normalisasi bobot otomatis ke 100%, serta editor rubrik skoring skala 1–5.
- **Data Alternatif (`/alternatives`)**: CRUD alternatif dengan konversi otomatis nilai riil ke skor 1–5 dan pratinjau skor langsung.
- **Panduan (`/guide`) & Backup (`/backup`)**: Panduan rumus TOPSIS serta ekspor/impor data portabel berformat JSON (berbasis kode alami) dan skrip SQL data.

## Instalasi Lokal (MySQL Default)

1. Salin berkas konfigurasi lingkungan:
   ```bash
   cp .env.example .env
   ```
2. Pastikan koneksi default di `.env` mengarah ke MySQL lokal:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dss_topsis
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Pasang dependensi PHP dan buat key aplikasi:
   ```bash
   composer install
   php artisan key:generate
   ```
4. Buat database `dss_topsis` di MySQL, lalu jalankan migrasi & seeder data awal:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Migrasi ke PostgreSQL atau Oracle di Komputer Lain

Skema database (`dss_studies`, `dss_criteria`, `dss_score_rules`, `dss_alternatives`, `dss_evaluations`) memakai Laravel Schema Builder netral (tanpa `ENUM` spesifik MySQL, tanpa fungsi SQL khusus vendor, serta nama tabel/indeks `<= 28` karakter).

### Opsi A: PostgreSQL (`pgsql`)
1. Aktifkan ekstensi PHP `pdo_pgsql` dan `pgsql` di `php.ini`.
2. Buat database kosong `dss_topsis` di PostgreSQL.
3. Ubah `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=dss_topsis
   DB_USERNAME=postgres
   DB_PASSWORD=password_anda
   ```
4. Jalankan `php artisan migrate --seed`, atau impor file `.json` cadangan melalui menu **Backup & Pulihkan Data** (`/backup`).

### Opsi B: Oracle Database (`oracle`)
1. Aktifkan ekstensi `oci8` + Oracle Instant Client pada PHP.
2. Pasang driver Laravel Oracle:
   ```bash
   composer require yajra/laravel-oci8
   ```
3. Sesuaikan `.env` (blok `oracle` sudah disiapkan di `config/database.php`):
   ```env
   DB_CONNECTION=oracle
   DB_HOST=127.0.0.1
   DB_PORT=1521
   DB_DATABASE=XE
   DB_SERVICE_NAME=XEPDB1
   DB_USERNAME=system
   DB_PASSWORD=password_anda
   ```
4. Jalankan `php artisan migrate --seed`, lalu muat data cadangan melalui fitur Impor JSON di `/backup`.

## Pengujian Otomatis

```bash
php artisan test
```
