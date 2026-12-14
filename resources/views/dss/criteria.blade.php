@extends('layouts.app')

@section('title', 'Kriteria & Bobot · SPK TOPSIS')
@section('page_title', 'Kriteria, Atribut & Bobot (W)')
@section('page_subtitle', 'Atur kriteria penilaian, arah Cost atau Benefit, serta bobot desimal (total wajib 1.00 / 100%).')

@section('topbar_cta')
    <button type="button" class="btn btn-primary" data-toggle-target="addCriterionDrawer" aria-expanded="false">
        + Tambah Kriteria Baru
    </button>
@endsection

@section('content')
    <section id="addCriterionDrawer" class="drawer-panel" hidden>
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Tambah Kriteria Penilaian Baru</h2>
                <p class="panel-desc">Sistem otomatis membuat 5 level rubrik skoring (1–5) yang bisa Anda sesuaikan kapan saja.</p>
            </div>
        </div>

        <form action="{{ route('dss.criteria.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="field">
                <label for="critCode">Kode Kriteria</label>
                <input id="critCode" name="code" type="text" class="input mono-num" required value="{{ old('code', $suggestedCode) }}" placeholder="Misal: C7">
            </div>
            <div class="field">
                <label for="critName">Nama Kriteria</label>
                <input id="critName" name="name" type="text" class="input" required value="{{ old('name') }}" placeholder="Misal: Dukungan Backup Otomatis">
            </div>
            <div class="field">
                <label for="critAttr">Jenis Atribut TOPSIS</label>
                <select id="critAttr" name="attr_kind" class="select" required>
                    <option value="benefit" @selected(old('attr_kind') === 'benefit')>Benefit (Makin besar makin bagus, misal RAM / SLA)</option>
                    <option value="cost" @selected(old('attr_kind') === 'cost')>Cost (Makin kecil makin bagus, misal Biaya / Ping)</option>
                </select>
            </div>
            <div class="field">
                <label for="critWeight">Bobot Desimal (0.01 – 1.00)</label>
                <input id="critWeight" name="weight" type="number" step="0.0001" min="0.0001" max="1" class="input mono-num" required value="{{ old('weight', '0.10') }}">
                <span class="field-hint">Misal 0.15 berarti 15%. Anda bisa menekan tombol Normalisasi setelah menambah.</span>
            </div>
            <div class="field">
                <label for="critUnit">Satuan Pengukuran (Opsional)</label>
                <input id="critUnit" name="unit_label" type="text" class="input" value="{{ old('unit_label') }}" placeholder="Misal: Rp / Bulan, GB, %, ms, Skor">
            </div>
            <div class="field">
                <label for="critInputMode">Cara Input Penilaian Alternatif</label>
                <select id="critInputMode" name="input_mode" class="select" required>
                    <option value="numeric_rule" @selected(old('input_mode') === 'numeric_rule')>Angka Riil → Konversi Otomatis Skala 1–5</option>
                    <option value="direct_score" @selected(old('input_mode') === 'direct_score')>Pilih Skor Langsung (Skala 1–5)</option>
                </select>
            </div>
            <div class="field is-full">
                <label for="critNote">Keterangan Arah Penilaian</label>
                <input id="critNote" name="direction_note" type="text" class="input" value="{{ old('direction_note') }}" placeholder="Contoh: Semakin kecil biaya semakin baik (Skor 1 = Sangat Murah, Skor 5 = Sangat Mahal)">
            </div>
            <div class="field is-full" style="flex-direction: row; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
                <button type="button" class="btn btn-secondary" data-toggle-target="addCriterionDrawer">Tutup</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Validasi &amp; Distribusi Bobot Kriteria</h2>
                <p class="panel-desc">
                    Total bobot seluruh kriteria saat ini:
                    <strong class="mono-num">{{ number_format($calc['total_weight'], 4, '.', '') }} ({{ number_format($calc['weight_percent'], 2, '.', '') }}%)</strong>.
                    @if($calc['weight_valid'])
                        Semua bobot telah memenuhi syarat mutlak TOPSIS (= 1.00).
                    @else
                        Selisih dari 1.00: <strong class="mono-num">{{ number_format($calc['weight_diff'], 4, '.', '') }}</strong>. Gunakan tombol normalisasi otomatis atau sesuaikan manual di tabel bawah.
                    @endif
                </p>
            </div>

            @if(!$calc['weight_valid'] && $criteria->isNotEmpty())
                <form action="{{ route('dss.criteria.normalize') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-emerald btn-sm">Normalisasi Bobot Otomatis ke 100%</button>
                </form>
            @endif
        </div>

        <div class="gauge-track" style="margin-bottom: 1rem;">
            <div class="gauge-fill" style="width: {{ min(100, max(0, $calc['weight_percent'])) }}%; background: {{ $calc['weight_valid'] ? 'var(--emerald)' : 'var(--copper)' }};"></div>
        </div>

        @if($criteria->isEmpty())
            <div class="empty-state" style="margin-top: 1rem;">
                <h3>Belum Ada Kriteria</h3>
                <p>Tambahkan kriteria penilaian pertama Anda (misalnya Biaya, Kualitas, atau Kecepatan) agar alternatif bisa dinilai.</p>
                <button type="button" class="btn btn-primary" data-toggle-target="addCriterionDrawer">+ Tambah Kriteria Pertama</button>
            </div>
        @else
            <form action="{{ route('dss.criteria.weights') }}" method="POST">
                @csrf
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria &amp; Arah Penilaian</th>
                                <th>Atribut</th>
                                <th>Mode Input</th>
                                <th>Bobot Desimal (Wj)</th>
                                <th>Persen</th>
                                <th>Rubrik Skala 1–5</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criteria as $crit)
                                <tr>
                                    <td class="mono-num"><span class="badge badge-neutral badge-mono">{{ $crit->code }}</span></td>
                                    <td>
                                        <div style="font-weight: 600;">{{ $crit->name }}</div>
                                        @if($crit->unit_label)
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">Satuan: {{ $crit->unit_label }}</div>
                                        @endif
                                        @if($crit->direction_note)
                                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.1875rem; max-width: 44ch;">{{ $crit->direction_note }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $crit->isCost() ? 'badge-cost' : 'badge-benefit' }}">
                                            {{ strtoupper($crit->attr_kind) }}
                                        </span>
                                    </td>
                                    <td style="font-size: 0.8125rem;">
                                        {{ $crit->input_mode === 'numeric_rule' ? 'Konversi Otomatis' : 'Skor Langsung' }}
                                    </td>
                                    <td style="min-width: 130px;">
                                        <input
                                            type="number"
                                            name="weights[{{ $crit->id }}]"
                                            value="{{ number_format($crit->weight, 4, '.', '') }}"
                                            step="0.0001"
                                            min="0.0001"
                                            max="1"
                                            class="input input-sm mono-num"
                                            aria-label="Bobot {{ $crit->code }}"
                                        >
                                    </td>
                                    <td class="mono-num" style="font-weight: 600;">{{ number_format($crit->weight * 100, 1, '.', '') }}%</td>
                                    <td style="font-size: 0.75rem; color: var(--text-muted); min-width: 185px;">
                                        @php
                                            $s1 = $crit->scoreRules->firstWhere('score_val', 1);
                                            $s5 = $crit->scoreRules->firstWhere('score_val', 5);
                                        @endphp
                                        <div>1: {{ $s1?->range_label ?? '-' }}</div>
                                        <div>5: {{ $s5?->range_label ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.375rem; flex-wrap: wrap;">
                                            <a href="{{ route('dss.criteria.edit', $crit) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                            <button type="submit" form="delete-crit-{{ $crit->id }}" class="btn btn-danger-outline btn-sm">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan Bobot</button>
                </div>
            </form>

            @foreach($criteria as $crit)
                <form id="delete-crit-{{ $crit->id }}" action="{{ route('dss.criteria.destroy', $crit) }}" method="POST" style="display:none;" data-confirm="Hapus kriteria {{ $crit->code }} ({{ $crit->name }}) beserta seluruh nilai alternatif pada kriteria ini?">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </section>

    @if($criteria->isNotEmpty())
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Tabel Parameter &amp; Rentang Skoring Kriteria (Skala 1 – 5)</h2>
                    <p class="panel-desc">Panduan arah nilai riil menjadi skor Matriks Keputusan (X) untuk menghindari pembalikan ganda Cost vs Benefit.</p>
                </div>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Kriteria</th>
                            <th>Atribut</th>
                            <th>Skor 1</th>
                            <th>Skor 2</th>
                            <th>Skor 3</th>
                            <th>Skor 4</th>
                            <th>Skor 5</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criteria as $crit)
                            @php $rulesByVal = $crit->scoreRules->keyBy('score_val'); @endphp
                            <tr>
                                <td class="mono-num"><span class="badge badge-neutral badge-mono">{{ $crit->code }}</span></td>
                                <td style="font-weight: 600;">{{ $crit->name }}</td>
                                <td><span class="badge {{ $crit->isCost() ? 'badge-cost' : 'badge-benefit' }}">{{ strtoupper($crit->attr_kind) }}</span></td>
                                @for($s = 1; $s <= 5; $s++)
                                    @php $r = $rulesByVal->get($s); @endphp
                                    <td style="font-size: 0.8125rem;">
                                        <div style="font-weight: 600;">{{ $r?->range_label ?? '-' }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $r?->qual_label ?? '' }}</div>
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
