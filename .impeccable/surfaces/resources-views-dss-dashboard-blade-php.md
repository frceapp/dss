---
version: 1
slug: "resources-views-dss-dashboard-blade-php"
primary_target: "resources/views/dss/dashboard.blade.php"
related_targets: ["resources/views/layouts/app.blade.php","resources/views/dss/studies.blade.php","resources/views/dss/criteria.blade.php","resources/views/dss/criterion-edit.blade.php","resources/views/dss/alternatives.blade.php","resources/views/dss/alternative-form.blade.php","resources/views/dss/calculations.blade.php","resources/views/dss/guide.blade.php","resources/views/dss/migration.blade.php"]
---

# Surface Brief: Workspace SPK TOPSIS Laravel (Redesigned Reference World)

- **Scope:** Seluruh aplikasi web CRUD SPK TOPSIS (`dashboard`, `calculations`, `studies`, `criteria`, `alternatives`, `guide`, `backup`).
- **Visitor Mode:** operate
- **Audience & Job:** Mahasiswa, peneliti, dan analis IT yang mengelola kriteria, bobot, rubrik skoring 1–5, dan alternatif secara langsung (tanpa login), menelusuri perhitungan 7 langkah TOPSIS, serta mencadangkan/memulihkan data portabel.
- **Memorable Moment:** Peringkat 3 besar tampil pada kartu kalibrasi skor (0.00–1.00) dengan bilah progres dan nilai `Di-` / `Di+`, didampingi 3 langkah alur kerja dan sidebar teal gelap yang mengelompokkan menu secara intuitif.
- **Constraints:** Laravel 11 + Blade + vanilla CSS/JS; koneksi backend tetap portabel MySQL/PostgreSQL/Oracle tanpa menyebut nama engine database di antarmuka aplikasi; dua dataset awal tersedia (`CLOUD-TOPSIS` dari Excel & dummy `LAPTOP-DEV`).

## Direction contract

- **THESIS:** Menggantikan struktur awal dengan antarmuka analitik hangat-klinis bertema krim dan teal gelap yang mengelompokkan seluruh fitur ke dalam tiga kategori menu logis (`Analisis & Simulasi`, `Kelola Data Master`, `Referensi & Cadangan`), sehingga alur SPK TOPSIS terasa terarah sejak pandangan pertama.
- **OWN-WORLD:** Latar kanvas krim hangat (`#FAF8F3`), panel putih rata berbatas garis tipis (`#FFFFFF` / `#E4E0D5`) tanpa bayangan menonjol, sidebar teal klinis gelap (`#0F3D3E`) dengan item aktif (`#16595A`) dan label grup huruf kecil-kapital (`#90B7B4`), aksen utama teal (`#0F5C5E`) untuk CTA dan atribut `Benefit`, tembaga hangat (`#B85D19` / `#8E410B`) untuk `Cost` dan peringatan, hijau zamrud (`#157347`) untuk status valid/terbaik, serta tipografi self-hosted `Public Sans` dan `JetBrains Mono` tabular.
- **STORY:** Pengunjung langsung melihat judul studi dan alur 3 langkah (Kriteria → Alternatif → Matriks & Ranking), membandingkan skor kalibrasi 3 besar (`Vi`), meninjau komposisi bobot `Cost` vs `Benefit`, serta menelusuri rincian baris atau berpindah menu secara terstruktur.
- **FIRST VIEWPORT:** Sidebar kiri teal gelap terkelompok di kiri bersama area konten kanan yang dibuka oleh header halaman berbatas garis tipis (`<h1>`, deskripsi, status `ΣWj = 1.00`, dan `+ Tambah Alternatif`), diikuti bilah stepper 3 tahap, panel kalibrasi skor 3 besar (`0.00 – 1.00`), komposisi kriteria, dan tabel peringkat akhir.
- **FORM:** Pinned user reference (`http://127.0.0.1:8090/`, `seed: none (pinned)` — "aku lebih suka dibuat seperti ini http://127.0.0.1:8090/, menunya dikelompokan agar lebih jelas").
- **FINISH:** "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"
