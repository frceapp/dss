@extends('layouts.app')

@section('title', 'Panduan Metode TOPSIS · SPK TOPSIS')
@section('page_title', 'Panduan Metode TOPSIS & Aturan Skoring')
@section('page_subtitle', 'Referensi ringkas tentang konsep Cost vs Benefit, konversi skala 1–5, serta tujuh langkah matematis metode TOPSIS.')

@section('topbar_cta')
    <a href="{{ route('dss.dashboard') }}" class="btn btn-primary">Kembali ke Ringkasan</a>
@endsection

@section('content')
    <div class="two-col">
        <section class="panel">
            <h2 class="panel-title">Arah Atribut Cost vs Benefit (Anti Pembalikan Ganda)</h2>
            <p class="panel-desc" style="margin-bottom: 1rem;">
                Agar peringkat akurat, nilai skor skala 1–5 pada Matriks Keputusan (X) mengikuti arah nilai riilnya:
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <div class="drawer-panel">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.375rem;">
                        <span class="badge badge-benefit">BENEFIT</span>
                        <strong>Semakin Besar Nilai, Semakin Baik</strong>
                    </div>
                    <p style="margin: 0; font-size: 0.84375rem; color: var(--text-body);">
                        Contoh: Kapasitas RAM, Jaminan SLA Uptime, Kapasitas NVMe. Skor <code class="inline-code">5</code> adalah terbaik.
                        Solusi ideal positif menggunakan nilai maksimum (<code class="inline-code">A+ = MAX</code>) dan ideal negatif menggunakan minimum (<code class="inline-code">A- = MIN</code>).
                    </p>
                </div>

                <div class="drawer-panel">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.375rem;">
                        <span class="badge badge-cost">COST</span>
                        <strong>Semakin Kecil Nilai, Semakin Baik</strong>
                    </div>
                    <p style="margin: 0; font-size: 0.84375rem; color: var(--text-body);">
                        Contoh: Biaya Sewa Bulanan, Latensi Ping, Respon Tiket. Skor <code class="inline-code">1</code> adalah terbaik (paling murah/cepat) dan <code class="inline-code">5</code> terburuk.
                        Solusi ideal positif menggunakan nilai minimum (<code class="inline-code">A+ = MIN</code>) dan ideal negatif menggunakan maksimum (<code class="inline-code">A- = MAX</code>).
                    </p>
                </div>
            </div>
        </section>

        <section class="panel">
            <h2 class="panel-title">Alur Penggunaan Aplikasi CRUD</h2>
            <p class="panel-desc" style="margin-bottom: 1rem;">
                Urutan paling cepat untuk menyusun studi keputusan baru maupun mengubah data bawaan:
            </p>
            <ol style="margin: 0; padding-left: 1.25rem; font-size: 0.875rem; color: var(--text-body); line-height: 1.75;">
                <li><strong>Pilih atau Buat Studi Kasus</strong> di menu <em>Studi Kasus</em> (sudah tersedia dua dataset siap pakai).</li>
                <li><strong>Atur Kriteria &amp; Bobot</strong> di menu <em>Kriteria &amp; Bobot</em>; pastikan total bobot sama dengan <code class="inline-code">1.00 (100%)</code> atau tekan tombol Normalisasi Otomatis.</li>
                <li><strong>Tambahkan &amp; Nilai Alternatif</strong> di menu <em>Data Alternatif</em>; masukkan angka riil (biaya, RAM, SLA, ping, dll.) dan sistem otomatis mengonversinya ke skor 1–5.</li>
                <li><strong>Audit Matriks &amp; Ranking</strong> di <em>Ringkasan &amp; Ranking</em> serta <em>Matriks 7 Langkah</em>, lalu ekspor CSV atau PDF bila perlu.</li>
            </ol>
        </section>
    </div>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Ringkasan 7 Langkah &amp; Rumus Matematis Metode TOPSIS</h2>
                <p class="panel-desc">Setiap langkah di bawah dihitung secara langsung dan transparan pada menu Matriks 7 Langkah.</p>
            </div>
            <a href="{{ route('dss.calculations.index') }}" class="btn btn-secondary btn-sm">Buka Matriks 7 Langkah</a>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tahap</th>
                        <th>Nama Langkah</th>
                        <th>Rumus Matematis</th>
                        <th>Penjelasan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="mono-num">1</td>
                        <td style="font-weight: 600;">Matriks Keputusan (X)</td>
                        <td><span class="formula-box">X = [x_ij]</span></td>
                        <td>Nilai skor (1–5) tiap alternatif i pada kriteria j hasil konversi data riil atau input langsung.</td>
                    </tr>
                    <tr>
                        <td class="mono-num">2</td>
                        <td style="font-weight: 600;">Pembagi Normalisasi</td>
                        <td><span class="formula-box">√(Σ x_ij²)</span></td>
                        <td>Akar dari jumlah kuadrat skor seluruh alternatif pada masing-masing kolom kriteria.</td>
                    </tr>
                    <tr>
                        <td class="mono-num">3</td>
                        <td style="font-weight: 600;">Matriks Ternormalisasi (R)</td>
                        <td><span class="formula-box">r_ij = x_ij / √(Σ x_ij²)</span></td>
                        <td>Menyeragamkan skala antar kriteria ke dalam rentang vektor satuan.</td>
                    </tr>
                    <tr>
                        <td class="mono-num">4</td>
                        <td style="font-weight: 600;">Matriks Terbobot (Y)</td>
                        <td><span class="formula-box">y_ij = w_j × r_ij</span></td>
                        <td>Mengalikan elemen ternormalisasi R dengan bobot preferensi W_j masing-masing kriteria.</td>
                    </tr>
                    <tr>
                        <td class="mono-num">5</td>
                        <td style="font-weight: 600;">Solusi Ideal Positif &amp; Negatif (A+, A-)</td>
                        <td><span class="formula-box">y_j+ / y_j-</span></td>
                        <td>Untuk Benefit: A+ = max(y), A- = min(y). Untuk Cost: A+ = min(y), A- = max(y).</td>
                    </tr>
                    <tr>
                        <td class="mono-num">6</td>
                        <td style="font-weight: 600;">Jarak Euclidean (Di+, Di-)</td>
                        <td><span class="formula-box">Di± = √Σ(y_ij - y_j±)²</span></td>
                        <td>Mengukur jarak kedekatan setiap alternatif terhadap solusi ideal positif dan negatif.</td>
                    </tr>
                    <tr>
                        <td class="mono-num">7</td>
                        <td style="font-weight: 600;">Nilai Preferensi (Vi) &amp; Peringkat</td>
                        <td><span class="formula-box">Vi = Di- / (Di- + Di+)</span></td>
                        <td>Nilai antara 0 hingga 1; alternatif dengan nilai Vi tertinggi menempati Peringkat 1.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
