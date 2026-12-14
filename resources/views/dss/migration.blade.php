@extends('layouts.app')

@section('title', 'Backup & Pulihkan Data · SPK TOPSIS')
@section('page_title', 'Backup, Ekspor & Pemulihan Data')
@section('page_subtitle', 'Simpan salinan seluruh studi kasus, kriteria, rubrik skoring, dan alternatif ke file portabel, atau pulihkan kembali kapan saja.')

@section('content')
    <div class="two-col">
        <section class="panel" style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <h2 class="panel-title">Ekspor &amp; Cadangkan Data</h2>
                <p class="panel-desc" style="margin-bottom: 0.875rem;">
                    Berkas cadangan JSON menyimpan struktur studi kasus menggunakan kode alami (<code class="inline-code">C1</code>, <code class="inline-code">A1</code>, dst.) sehingga mudah dipindahkan dan dimuat ulang tanpa bentrok nomor urut.
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.625rem;">
                    <a href="{{ route('dss.migration.export-json', ['scope' => 'all']) }}" class="btn btn-primary btn-sm">Unduh Semua Studi (JSON)</a>
                    <a href="{{ route('dss.migration.export-json', ['scope' => 'active']) }}" class="btn btn-secondary btn-sm">Unduh Studi Aktif (JSON)</a>
                    <a href="{{ route('dss.migration.export-sql') }}" class="btn btn-secondary btn-sm">Unduh Skrip SQL Data</a>
                    <a href="{{ route('dss.calculations.csv') }}" class="btn btn-secondary btn-sm">Unduh Ranking (CSV)</a>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-plate); margin: 0;">

            <div>
                <h2 class="panel-title" style="font-size: 0.9375rem;">Ringkasan Data Tersimpan Saat Ini</h2>
                <div class="detail-grid" style="margin-top: 0.625rem;">
                    <div class="detail-item">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Studi Kasus</div>
                        <div class="mono-num" style="font-size: 1.25rem; font-weight: 700;">{{ $diagnostics['counts']['studies'] ?? 0 }}</div>
                    </div>
                    <div class="detail-item">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Kriteria</div>
                        <div class="mono-num" style="font-size: 1.25rem; font-weight: 700;">{{ $diagnostics['counts']['criteria'] ?? 0 }}</div>
                    </div>
                    <div class="detail-item">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Rubrik Skoring</div>
                        <div class="mono-num" style="font-size: 1.25rem; font-weight: 700;">{{ $diagnostics['counts']['score_rules'] ?? 0 }}</div>
                    </div>
                    <div class="detail-item">
                        <div style="font-size: 0.75rem; color: var(--text-muted);">Alternatif</div>
                        <div class="mono-num" style="font-size: 1.25rem; font-weight: 700;">{{ $diagnostics['counts']['alternatives'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel" style="display: flex; flex-direction: column; gap: 1rem;">
            <div>
                <h2 class="panel-title">Impor / Pulihkan dari Berkas JSON</h2>
                <p class="panel-desc" style="margin-bottom: 0.75rem;">
                    Unggah berkas <code class="inline-code">.json</code> hasil ekspor sebelumnya untuk memuat data studi kasus ke aplikasi ini.
                </p>
                <form action="{{ route('dss.migration.import-json') }}" method="POST" enctype="multipart/form-data" class="form-grid">
                    @csrf
                    <div class="field">
                        <label for="jsonFile">Pilih Berkas Backup (.json)</label>
                        <input id="jsonFile" name="json_file" type="file" accept=".json,application/json" class="input input-sm" required>
                    </div>
                    <div class="field">
                        <label for="importMode">Mode Impor</label>
                        <select id="importMode" name="import_mode" class="select input-sm">
                            <option value="merge">Gabung / Timpa Kode Studi yang Sama</option>
                            <option value="replace_all">Bersihkan Data Lalu Muat Ulang Semua</option>
                        </select>
                    </div>
                    <div class="field is-full">
                        <button type="submit" class="btn btn-emerald btn-sm">Jalankan Impor Data</button>
                    </div>
                </form>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--border-plate); margin: 0;">

            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                <div>
                    <strong style="font-size: 0.875rem;">Pulihkan Data Awal (Dummy &amp; Excel)</strong>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                        Mengembalikan studi Cloud Server (<code class="inline-code">CLOUD-TOPSIS</code>) dan studi dummy (<code class="inline-code">LAPTOP-DEV</code>) ke kondisi awal.
                    </div>
                </div>
                <form action="{{ route('dss.migration.reseed') }}" method="POST" data-confirm="Kembalikan data bawaan (Cloud Server & Laptop Engineering) ke kondisi awal?">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Reset Data Awal</button>
                </form>
            </div>
        </section>
    </div>
@endsection
