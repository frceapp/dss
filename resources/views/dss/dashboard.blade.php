@extends('layouts.app')

@section('title', 'Ringkasan & Ranking · SPK TOPSIS')
@section('page_title', $activeStudy->title)
@section('page_subtitle', $activeStudy->author_note ? 'Studi Kasus '.$activeStudy->code.' · '.$activeStudy->author_note : 'Kelola kriteria, nilai alternatif, dan telusuri hasil perangkingan metode TOPSIS.')

@section('topbar_cta')
    <a href="{{ route('dss.alternatives.create') }}" class="btn btn-primary">+ Tambah Alternatif</a>
@endsection

@section('content')
    <nav class="stepper-bar" aria-label="Tahapan Evaluasi TOPSIS">
        <a href="{{ route('dss.criteria.index') }}" class="stepper-item">
            <span class="step-num">1</span>
            <span>Atur Kriteria &amp; Bobot ({{ $criteriaCount }})</span>
        </a>
        <span class="step-arrow" aria-hidden="true">→</span>
        <a href="{{ route('dss.alternatives.index') }}" class="stepper-item">
            <span class="step-num">2</span>
            <span>Isi Nilai Alternatif ({{ $alternativesCount }})</span>
        </a>
        <span class="step-arrow" aria-hidden="true">→</span>
        <a href="{{ route('dss.calculations.index') }}" class="stepper-item">
            <span class="step-num">3</span>
            <span>Matriks 7 Langkah &amp; Ranking Akhir</span>
        </a>
    </nav>

    @if(!$calc['has_ready_data'])
        <section class="panel">
            <div class="empty-state">
                <h3>Data Kriteria atau Alternatif Belum Lengkap</h3>
                <p>
                    Studi kasus ini saat ini memiliki {{ $criteriaCount }} kriteria dan {{ $alternativesCount }} alternatif.
                    Lengkapi keduanya terlebih dahulu agar perhitungan TOPSIS dapat menentukan peringkat terbaik.
                </p>
                <div style="display: flex; justify-content: center; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="{{ route('dss.criteria.index') }}" class="btn btn-secondary">Kelola Kriteria ({{ $criteriaCount }})</a>
                    <a href="{{ route('dss.alternatives.create') }}" class="btn btn-primary">+ Tambah Alternatif</a>
                </div>
            </div>
        </section>
    @else
        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Kalibrasi Skor Preferensi TOPSIS (0.00 – 1.00)</h2>
                    <p class="panel-desc">{{ $calc['conclusion'] }}</p>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="{{ route('dss.calculations.index') }}" class="btn btn-secondary btn-sm">Matriks 7 Langkah</a>
                    <a href="{{ route('dss.calculations.csv') }}" class="btn btn-secondary btn-sm">Unduh CSV</a>
                </div>
            </div>

            <div class="three-col">
                @foreach(array_slice($calc['ranking'], 0, 3) as $row)
                    @php $alt = $row['alternative']; @endphp
                    <article class="gauge-card {{ $row['is_winner'] ? 'is-winner' : '' }}">
                        <div class="gauge-top">
                            <div style="min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.375rem; flex-wrap: wrap;">
                                    <span class="badge badge-neutral badge-mono">{{ $alt->code }}</span>
                                    @if($row['is_winner'])
                                        <span class="badge badge-valid">Peringkat #1 · Terbaik</span>
                                    @else
                                        <span class="badge badge-neutral">Peringkat #{{ $row['rank'] }}</span>
                                    @endif
                                </div>
                                <div style="font-weight: 700; font-size: 0.9375rem; margin-top: 0.4375rem;">{{ $alt->name }}</div>
                            </div>
                            <div class="gauge-score">{{ number_format($row['percentage'], 2, '.', '') }}%</div>
                        </div>

                        <div class="gauge-track" aria-label="Skor preferensi {{ $alt->name }}">
                            <div class="gauge-fill" style="width: {{ min(100, max(2, $row['percentage'])) }}%;"></div>
                        </div>

                        <div class="gauge-scale">
                            <span>0.00</span>
                            <span>Vi = {{ number_format($row['vi'], 4, '.', '') }}</span>
                            <span>1.00</span>
                        </div>
                        <div class="gauge-distances mono-num">
                            <span>Di-: {{ number_format($row['d_minus'], 4, '.', '') }}</span>
                            <span>Di+: {{ number_format($row['d_plus'], 4, '.', '') }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Komposisi Kriteria &amp; Bobot Aktif ({{ $criteriaCount }} Kriteria)</h2>
                    <p class="panel-desc">
                        <span style="color: var(--teal); font-weight: 600;">Benefit</span> (nilai makin besar makin baik) ·
                        <span style="color: var(--copper-ink); font-weight: 600;">Cost</span> (nilai makin kecil makin baik).
                    </p>
                </div>
                <a href="{{ route('dss.criteria.index') }}" class="btn btn-secondary btn-sm">Kelola Kriteria &amp; Bobot</a>
            </div>

            <div class="criteria-grid">
                @foreach($calc['criteria'] as $crit)
                    <a href="{{ route('dss.criteria.edit', $crit) }}" class="crit-tile {{ $crit->isCost() ? 'is-cost' : '' }}">
                        <div class="crit-tile-top">
                            <span class="badge {{ $crit->isCost() ? 'badge-cost' : 'badge-benefit' }} badge-mono">
                                {{ $crit->code }} · {{ strtoupper($crit->attr_kind) }}
                            </span>
                            <span class="crit-weight">{{ number_format($crit->weight * 100, 0) }}%</span>
                        </div>
                        <div class="crit-name">{{ $crit->name }}</div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Peringkat Akhir &amp; Rincian Penilaian Alternatif</h2>
                    <p class="panel-desc">Klik tombol <strong>Rincian</strong> pada baris mana pun untuk memeriksa nilai riil, skor skala 1–5, dan jarak solusi ideal.</p>
                </div>
                <a href="{{ route('dss.alternatives.index') }}" class="btn btn-secondary btn-sm">Kelola Semua Alternatif</a>
            </div>

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th class="hide-mobile">Kode</th>
                            <th>Nama Alternatif</th>
                            @foreach($calc['criteria']->take(1) as $crit)
                                <th class="hide-mobile">{{ $crit->code }} · {{ $crit->name }}</th>
                            @endforeach
                            <th class="hide-mobile">Rasio Vi</th>
                            <th>Preferensi</th>
                            <th class="hide-mobile">Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['ranking'] as $row)
                            @php
                                $alt = $row['alternative'];
                                $rowId = 'detail-row-'.$alt->id;
                            @endphp
                            <tr class="{{ $row['is_winner'] ? 'is-winner-row' : '' }}">
                                <td class="mono-num" style="font-weight: 700;">#{{ $row['rank'] }}</td>
                                <td class="mono-num hide-mobile"><span class="badge badge-neutral badge-mono">{{ $alt->code }}</span></td>
                                <td>
                                    <div style="font-weight: 600;">{{ $alt->name }}</div>
                                    @if($alt->spec_summary)
                                        <div style="font-size: 0.75rem; color: var(--text-muted);"><span class="show-mobile-only">{{ $alt->code }} · </span>{{ $alt->spec_summary }}</div>
                                    @else
                                        <div class="show-mobile-only" style="font-size: 0.75rem; color: var(--text-muted);">{{ $alt->code }}</div>
                                    @endif
                                </td>
                                @foreach($calc['criteria']->take(1) as $crit)
                                    @php $cell = $calc['matrix_x'][$alt->id][$crit->id] ?? null; @endphp
                                    <td class="hide-mobile" style="white-space: nowrap;">
                                        <span class="mono-num">{{ $cell['raw_text'] ?: ($cell['raw_number'] ?? '-') }}</span>
                                        <span class="badge badge-neutral badge-mono" style="margin-left: 0.25rem;">S{{ $cell['score'] ?? 0 }}</span>
                                    </td>
                                @endforeach
                                <td class="hide-mobile">
                                    <div class="mini-ratio">
                                        <span class="mini-track" aria-hidden="true">
                                            <span class="mini-fill" style="width: {{ min(100, max(2, $row['percentage'])) }}%;"></span>
                                        </span>
                                        <span class="mono-num" style="font-size: 0.75rem; color: var(--text-muted);">{{ number_format($row['percentage'], 2, '.', '') }}%</span>
                                    </div>
                                </td>
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($row['vi'], 4, '.', '') }}</td>
                                <td class="hide-mobile">
                                    @if($row['is_winner'])
                                        <span class="badge badge-valid">TERBAIK</span>
                                    @else
                                        <span class="badge badge-neutral">Rank {{ $row['rank'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.375rem; flex-wrap: nowrap;">
                                        <button type="button" class="btn btn-secondary btn-sm" data-toggle-target="{{ $rowId }}" aria-expanded="false">
                                            Rincian
                                        </button>
                                        <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn btn-secondary btn-sm hide-mobile">Ubah</a>
                                    </div>
                                </td>
                            </tr>
                            <tr id="{{ $rowId }}" class="detail-row" hidden>
                                <td colspan="{{ 7 + min(1, $calc['criteria']->count()) }}">
                                    <div class="detail-panel">
                                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                                            <strong>Rincian Evaluasi &amp; Jarak Ideal · {{ $alt->code }} ({{ $alt->name }})</strong>
                                            <div style="display: flex; align-items: center; gap: 0.625rem; flex-wrap: wrap;">
                                                <span class="mono-num" style="font-size: 0.8125rem; color: var(--text-muted);">
                                                    Di+ = {{ number_format($row['d_plus'], 6, '.', '') }} · Di- = {{ number_format($row['d_minus'], 6, '.', '') }} · Vi = {{ number_format($row['vi'], 6, '.', '') }}
                                                </span>
                                                <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn btn-secondary btn-sm">Ubah Nilai</a>
                                            </div>
                                        </div>
                                        <div class="detail-grid">
                                            @foreach($calc['criteria'] as $crit)
                                                @php
                                                    $cell = $calc['matrix_x'][$alt->id][$crit->id] ?? null;
                                                    $rVal = $calc['matrix_r'][$alt->id][$crit->id] ?? 0;
                                                    $yVal = $calc['matrix_y'][$alt->id][$crit->id] ?? 0;
                                                @endphp
                                                <div class="detail-item">
                                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.375rem;">
                                                        <span class="badge {{ $crit->isCost() ? 'badge-cost' : 'badge-benefit' }} badge-mono">{{ $crit->code }}</span>
                                                        <span class="mono-num" style="font-size: 0.75rem; font-weight: 700;">Skor X = {{ $cell['score'] ?? 0 }}</span>
                                                    </div>
                                                    <div style="font-size: 0.8125rem; font-weight: 600; margin-top: 0.375rem;">{{ $crit->name }}</div>
                                                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.125rem;">
                                                        Nilai: {{ $cell['raw_text'] ?: ($cell['raw_number'] ?? 'Belum diisi') }}
                                                    </div>
                                                    <div class="mono-num" style="font-size: 0.75rem; color: var(--text-body); margin-top: 0.25rem;">
                                                        R={{ number_format($rVal, 4, '.', '') }} · Y={{ number_format($yVal, 4, '.', '') }}
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
