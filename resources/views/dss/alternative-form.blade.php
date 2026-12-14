@extends('layouts.app')

@section('title', ($alternative ? 'Ubah Alternatif · '.$alternative->code : 'Tambah Alternatif Baru').' · SPK TOPSIS')
@section('page_title', $alternative ? 'Ubah Alternatif '.$alternative->code.' · '.$alternative->name : 'Tambah Alternatif Baru')
@section('page_subtitle', 'Isi nilai riil untuk setiap kriteria. Sistem otomatis mencocokkan angka ke skala 1–5 sesuai rubrik kriteria.')

@section('topbar_cta')
    <a href="{{ route('dss.alternatives.index') }}" class="btn btn-secondary">Kembali ke Daftar Alternatif</a>
@endsection

@section('content')
    <form
        action="{{ $alternative ? route('dss.alternatives.update', $alternative) : route('dss.alternatives.store') }}"
        method="POST"
        style="display: flex; flex-direction: column; gap: 1.25rem;"
    >
        @csrf
        @if($alternative)
            @method('PUT')
        @endif

        <section class="panel">
            <h2 class="panel-title" style="margin-bottom: 1rem;">Identitas Alternatif</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="altCode">Kode Alternatif</label>
                    <input id="altCode" name="code" type="text" class="input mono-num" required value="{{ old('code', $suggestedCode) }}" placeholder="Misal: A7">
                </div>
                <div class="field">
                    <label for="altName">Nama Alternatif / Penyedia</label>
                    <input id="altName" name="name" type="text" class="input" required value="{{ old('name', $alternative?->name) }}" placeholder="Misal: Hetzner Cloud (SG)">
                </div>
                <div class="field">
                    <label for="altSpec">Ringkasan Spesifikasi (Opsional)</label>
                    <input id="altSpec" name="spec_summary" type="text" class="input" value="{{ old('spec_summary', $alternative?->spec_summary) }}" placeholder="Misal: 4 vCPU / 8 GB RAM">
                </div>
                @if($alternative)
                    <div class="field">
                        <label for="altSeq">Urutan Baris</label>
                        <input id="altSeq" name="sort_seq" type="number" min="1" max="999" class="input mono-num" value="{{ old('sort_seq', $alternative->sort_seq) }}">
                    </div>
                @endif
                <div class="field is-full">
                    <label for="altNotes">Catatan Tambahan (Opsional)</label>
                    <textarea id="altNotes" name="notes" rows="2" class="textarea" placeholder="Informasi lokasi data center, catatan promo, atau keterangan tambahan.">{{ old('notes', $alternative?->notes) }}</textarea>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Penilaian per Kriteria ({{ $criteria->count() }} Kriteria)</h2>
                    <p class="panel-desc">Masukkan angka riil pada kolom nilai (atau pilih skor 1–5 secara langsung untuk kriteria kustom). Pratinjau skor akan langsung muncul di sebelah kanan.</p>
                </div>
            </div>

            @if($criteria->isEmpty())
                <div class="empty-state">
                    <h3>Belum Ada Kriteria Aktif</h3>
                    <p>Anda perlu menambahkan minimal satu kriteria sebelum memberi nilai pada alternatif.</p>
                    <a href="{{ route('dss.criteria.index') }}" class="btn btn-primary">Tambah Kriteria Terlebih Dahulu</a>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($criteria as $crit)
                        @php
                            $eval = $evaluationsMap[$crit->id] ?? null;
                            $rawNumVal = old("eval.{$crit->id}.raw_number", $eval?->raw_number);
                            $rawTextVal = old("eval.{$crit->id}.raw_text", $eval?->raw_text);
                            $manualScoreVal = old("eval.{$crit->id}.manual_score", $eval?->score_val ?? 3);
                            $isManualVal = old("eval.{$crit->id}.is_manual", $eval?->is_manual ?? ($crit->input_mode === 'direct_score'));
                            $rulesJson = $crit->scoreRules->map(fn($r) => [
                                'score_val' => $r->score_val,
                                'range_label' => $r->range_label,
                                'qual_label' => $r->qual_label,
                                'min_num' => $r->min_num,
                                'max_num' => $r->max_num,
                                'min_inclusive' => $r->min_inclusive,
                                'max_inclusive' => $r->max_inclusive,
                            ])->values();
                        @endphp

                        <div class="drawer-panel criterion-eval-card" data-rules='@json($rulesJson)' data-mode="{{ $crit->input_mode }}">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; flex-wrap: wrap; margin-bottom: 0.75rem;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                        <span class="badge badge-neutral badge-mono">{{ $crit->code }}</span>
                                        <strong style="font-size: 0.9375rem;">{{ $crit->name }}</strong>
                                        <span class="badge {{ $crit->isCost() ? 'badge-cost' : 'badge-benefit' }}">{{ strtoupper($crit->attr_kind) }}</span>
                                        <span class="badge badge-neutral badge-mono">Bobot {{ number_format($crit->weight * 100, 1) }}%</span>
                                    </div>
                                    @if($crit->direction_note)
                                        <div style="font-size: 0.8125rem; color: var(--text-muted); margin-top: 0.25rem;">{{ $crit->direction_note }}</div>
                                    @endif
                                </div>

                                <div class="badge badge-benefit badge-mono live-score-badge">
                                    Pratinjau Skor: {{ $eval?->score_val ?? '-' }}
                                </div>
                            </div>

                            <div class="form-grid">
                                @if($crit->input_mode === 'numeric_rule')
                                    <div class="field">
                                        <label for="rawNum{{ $crit->id }}">Nilai Angka Riil {{ $crit->unit_label ? "({$crit->unit_label})" : '' }}</label>
                                        <input
                                            id="rawNum{{ $crit->id }}"
                                            name="eval[{{ $crit->id }}][raw_number]"
                                            type="number"
                                            step="any"
                                            class="input mono-num js-raw-number"
                                            value="{{ $rawNumVal }}"
                                            placeholder="Contoh: {{ $crit->code === 'C1' ? '290000' : ($crit->code === 'C3' ? '99.95' : '8') }}"
                                        >
                                    </div>
                                    <div class="field">
                                        <label for="rawText{{ $crit->id }}">Teks Tampilan (Opsional)</label>
                                        <input
                                            id="rawText{{ $crit->id }}"
                                            name="eval[{{ $crit->id }}][raw_text]"
                                            type="text"
                                            class="input"
                                            value="{{ $rawTextVal }}"
                                            placeholder="Otomatis dari angka + satuan jika dikosongkan"
                                        >
                                    </div>
                                @else
                                    <div class="field">
                                        <label for="rawText{{ $crit->id }}">Keterangan Nilai (Opsional)</label>
                                        <input
                                            id="rawText{{ $crit->id }}"
                                            name="eval[{{ $crit->id }}][raw_text]"
                                            type="text"
                                            class="input"
                                            value="{{ $rawTextVal }}"
                                            placeholder="Misal: Dukungan baik"
                                        >
                                    </div>
                                @endif

                                <div class="field">
                                    <label for="manualScore{{ $crit->id }}">
                                        {{ $crit->input_mode === 'direct_score' ? 'Pilih Skor Skala (1–5)' : 'Skor Manual (jika override dicentang)' }}
                                    </label>
                                    <select id="manualScore{{ $crit->id }}" name="eval[{{ $crit->id }}][manual_score]" class="select js-manual-score">
                                        @foreach($crit->scoreRules as $rule)
                                            <option value="{{ $rule->score_val }}" @selected((int) $manualScoreVal === $rule->score_val)>
                                                Skor {{ $rule->score_val }} · {{ $rule->qual_label }} ({{ $rule->range_label }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @if($crit->input_mode === 'numeric_rule')
                                    <div class="field" style="justify-content: flex-end;">
                                        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; font-weight: 500;">
                                            <input type="checkbox" name="eval[{{ $crit->id }}][is_manual]" value="1" class="js-manual-toggle" @checked($isManualVal)>
                                            Gunakan pilihan skor manual (abaikan konversi otomatis)
                                        </label>
                                    </div>
                                @else
                                    <input type="hidden" name="eval[{{ $crit->id }}][is_manual]" value="1">
                                @endif
                            </div>

                            <div style="display: flex; flex-wrap: wrap; gap: 0.375rem; margin-top: 0.75rem;">
                                @foreach($crit->scoreRules as $rule)
                                    <span class="badge badge-neutral" style="font-size: 0.75rem;">
                                        <strong class="mono-num">S{{ $rule->score_val }}</strong>: {{ $rule->range_label }} ({{ $rule->qual_label }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 1.25rem;">
                    <a href="{{ route('dss.alternatives.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">{{ $alternative ? 'Simpan Perubahan Alternatif' : 'Simpan Alternatif Baru' }}</button>
                </div>
            @endif
        </section>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    function matchRule(rules, val) {
        if (Number.isNaN(val)) return null;
        for (const r of rules) {
            if (r.min_num !== null) {
                const min = parseFloat(r.min_num);
                if (r.min_inclusive ? val < min : val <= min) continue;
            }
            if (r.max_num !== null) {
                const max = parseFloat(r.max_num);
                if (r.max_inclusive ? val > max : val >= max) continue;
            }
            return r;
        }
        return null;
    }

    document.querySelectorAll('.criterion-eval-card').forEach(function (card) {
        const rules = JSON.parse(card.getAttribute('data-rules') || '[]');
        const mode = card.getAttribute('data-mode');
        const numInput = card.querySelector('.js-raw-number');
        const manualSelect = card.querySelector('.js-manual-score');
        const manualToggle = card.querySelector('.js-manual-toggle');
        const badge = card.querySelector('.live-score-badge');

        function updatePreview() {
            const useManual = mode === 'direct_score' || (manualToggle && manualToggle.checked);
            if (useManual && manualSelect) {
                const score = manualSelect.value;
                const found = rules.find(r => String(r.score_val) === String(score));
                badge.textContent = found ? `Skor Manual: ${found.score_val} (${found.qual_label})` : `Skor Manual: ${score}`;
                return;
            }
            if (numInput && numInput.value.trim() !== '') {
                const val = parseFloat(numInput.value);
                const matched = matchRule(rules, val);
                if (matched) {
                    badge.textContent = `Pratinjau Skor: ${matched.score_val} (${matched.qual_label})`;
                    if (manualSelect) manualSelect.value = String(matched.score_val);
                } else {
                    badge.textContent = 'Di luar rentang rubrik';
                }
            } else {
                badge.textContent = 'Pratinjau Skor: -';
            }
        }

        numInput?.addEventListener('input', updatePreview);
        manualSelect?.addEventListener('change', updatePreview);
        manualToggle?.addEventListener('change', updatePreview);
        updatePreview();
    });
})();
</script>
@endpush
