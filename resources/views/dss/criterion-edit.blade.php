@extends('layouts.app')

@section('title', 'Ubah Kriteria · '.$criterion->code)
@section('page_title', 'Ubah Kriteria '.$criterion->code.' · '.$criterion->name)
@section('page_subtitle', 'Sesuaikan bobot, atribut Cost/Benefit, serta rentang konversi otomatis untuk Skala 1 hingga 5.')

@section('topbar_cta')
    <a href="{{ route('dss.criteria.index') }}" class="btn btn-secondary">Kembali ke Daftar Kriteria</a>
@endsection

@section('content')
    <form action="{{ route('dss.criteria.update', $criterion) }}" method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2 class="panel-title" style="margin-bottom: 1rem;">Identitas &amp; Bobot Kriteria</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="code">Kode Kriteria</label>
                    <input id="code" name="code" type="text" class="input mono-num" required value="{{ old('code', $criterion->code) }}">
                </div>
                <div class="field">
                    <label for="name">Nama Kriteria</label>
                    <input id="name" name="name" type="text" class="input" required value="{{ old('name', $criterion->name) }}">
                </div>
                <div class="field">
                    <label for="attr_kind">Jenis Atribut TOPSIS</label>
                    <select id="attr_kind" name="attr_kind" class="select" required>
                        <option value="benefit" @selected(old('attr_kind', $criterion->attr_kind) === 'benefit')>Benefit (Nilai makin besar makin baik; A+ = MAX)</option>
                        <option value="cost" @selected(old('attr_kind', $criterion->attr_kind) === 'cost')>Cost (Nilai makin kecil makin baik; A+ = MIN)</option>
                    </select>
                </div>
                <div class="field">
                    <label for="weight">Bobot Desimal (Wj)</label>
                    <input id="weight" name="weight" type="number" step="0.0001" min="0.0001" max="1" class="input mono-num" required value="{{ old('weight', number_format($criterion->weight, 4, '.', '')) }}">
                </div>
                <div class="field">
                    <label for="unit_label">Satuan Pengukuran</label>
                    <input id="unit_label" name="unit_label" type="text" class="input" value="{{ old('unit_label', $criterion->unit_label) }}">
                </div>
                <div class="field">
                    <label for="input_mode">Mode Input Penilaian</label>
                    <select id="input_mode" name="input_mode" class="select" required>
                        <option value="numeric_rule" @selected(old('input_mode', $criterion->input_mode) === 'numeric_rule')>Angka Riil → Konversi Otomatis Skala 1–5</option>
                        <option value="direct_score" @selected(old('input_mode', $criterion->input_mode) === 'direct_score')>Pilih Skor Langsung (1–5)</option>
                    </select>
                </div>
                <div class="field">
                    <label for="sort_seq">Urutan Tampilan</label>
                    <input id="sort_seq" name="sort_seq" type="number" min="1" max="999" class="input mono-num" required value="{{ old('sort_seq', $criterion->sort_seq) }}">
                </div>
                <div class="field is-full">
                    <label for="direction_note">Keterangan Arah Penilaian</label>
                    <textarea id="direction_note" name="direction_note" rows="2" class="textarea">{{ old('direction_note', $criterion->direction_note) }}</textarea>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Aturan Rubrik Skoring (Skala 1 – 5)</h2>
                    <p class="panel-desc">
                        Untuk mode konversi angka riil, isi batas bawah (<code class="inline-code">Batas Min</code>) dan batas atas (<code class="inline-code">Batas Maks</code>) numerik.
                        Kosongkan Batas Min untuk rentang terbuka ke bawah, atau kosongkan Batas Maks untuk rentang terbuka ke atas.
                    </p>
                </div>
            </div>

            @php $rulesByVal = $criterion->scoreRules->keyBy('score_val'); @endphp
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Skor</th>
                            <th>Label Rentang Tampilan</th>
                            <th>Label Kualitatif</th>
                            <th>Batas Min</th>
                            <th>Inklusif (&ge;)</th>
                            <th>Batas Maks</th>
                            <th>Inklusif (&le;)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($s = 1; $s <= 5; $s++)
                            @php $r = $rulesByVal->get($s); @endphp
                            <tr>
                                <td class="mono-num"><span class="badge badge-neutral badge-mono">Skor {{ $s }}</span></td>
                                <td>
                                    <input type="text" name="rules[{{ $s }}][range_label]" class="input input-sm" required value="{{ old("rules.$s.range_label", $r?->range_label ?? "Skor $s") }}">
                                </td>
                                <td>
                                    <input type="text" name="rules[{{ $s }}][qual_label]" class="input input-sm" required value="{{ old("rules.$s.qual_label", $r?->qual_label ?? '-') }}">
                                </td>
                                <td>
                                    <input type="number" step="any" name="rules[{{ $s }}][min_num]" class="input input-sm mono-num" value="{{ old("rules.$s.min_num", $r?->min_num) }}" placeholder="-∞">
                                </td>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="rules[{{ $s }}][min_inclusive]" value="1" @checked(old("rules.$s.min_inclusive", $r?->min_inclusive ?? true))>
                                </td>
                                <td>
                                    <input type="number" step="any" name="rules[{{ $s }}][max_num]" class="input input-sm mono-num" value="{{ old("rules.$s.max_num", $r?->max_num) }}" placeholder="+∞">
                                </td>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="rules[{{ $s }}][max_inclusive]" value="1" @checked(old("rules.$s.max_inclusive", $r?->max_inclusive ?? true))>
                                </td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.25rem;">
                <a href="{{ route('dss.criteria.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Kriteria &amp; Sinkronkan Skor</button>
            </div>
        </section>
    </form>
@endsection
