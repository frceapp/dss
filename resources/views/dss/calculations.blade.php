@extends('layouts.app')

@section('title', 'Matriks 7 Langkah TOPSIS · SPK TOPSIS')
@section('page_title', 'Perhitungan Lengkap 7 Langkah Metode TOPSIS')
@section('page_subtitle', 'Transparansi penuh seluruh matriks matematis dari konversi skor X hingga nilai preferensi akhir Vi.')

@section('topbar_cta')
    <button type="button" class="btn btn-secondary btn-sm no-print" onclick="window.print()">Cetak / PDF</button>
    <a href="{{ route('dss.calculations.csv') }}" class="btn btn-primary btn-sm no-print">Unduh Hasil CSV</a>
@endsection

@section('content')
    @if(!$calc['has_ready_data'])
        <section class="panel">
            <div class="empty-state">
                <h3>Belum Ada Data Untuk Dihitung</h3>
                <p>Tambahkan minimal satu kriteria dan satu alternatif untuk melihat seluruh 7 langkah matriks TOPSIS.</p>
                <a href="{{ route('dss.dashboard') }}" class="btn btn-primary">Kembali ke Ringkasan</a>
            </div>
        </section>
    @else
        <nav class="step-jump-row no-print" aria-label="Navigasi langkah TOPSIS">
            <a href="#langkah-1" class="step-jump">1. Matriks X</a>
            <a href="#langkah-2" class="step-jump">2. Kuadrat &amp; Pembagi</a>
            <a href="#langkah-3" class="step-jump">3. Normalisasi (R)</a>
            <a href="#langkah-4" class="step-jump">4. Terbobot (Y)</a>
            <a href="#langkah-5" class="step-jump">5. Solusi Ideal A+ / A-</a>
            <a href="#langkah-6" class="step-jump">6. Jarak Di+ &amp; Di-</a>
            <a href="#langkah-7" class="step-jump">7. Preferensi Vi &amp; Ranking</a>
        </nav>

        {{-- Langkah 1 --}}
        <section id="langkah-1" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 1 · Matriks Keputusan (X) — Konversi Nilai Riil ke Skala 1–5</h2>
                    <p class="panel-desc">Setiap nilai alternatif dikonversi ke skor 1–5. Untuk kriteria Cost, Skor 1 adalah terbaik; untuk Benefit, Skor 5 adalah terbaik.</p>
                </div>
                <span class="formula-box">X = [x_ij]</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            @foreach($calc['criteria'] as $c)
                                <th>{{ $c->code }} ({{ strtoupper($c->attr_kind) }} · {{ number_format($c->weight, 2) }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['alternatives'] as $alt)
                            <tr>
                                <td class="mono-num"><span class="badge badge-neutral badge-mono">{{ $alt->code }}</span></td>
                                <td style="font-weight: 600;">{{ $alt->name }}</td>
                                @foreach($calc['criteria'] as $c)
                                    @php $cell = $calc['matrix_x'][$alt->id][$c->id]; @endphp
                                    <td class="mono-num">
                                        <strong>{{ $cell['score'] }}</strong>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);">({{ $cell['raw_text'] ?: ($cell['raw_number'] ?? '-') }})</span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 2 --}}
        <section id="langkah-2" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 2 · Kuadrat Elemen (Xij²) dan Pembagi Normalisasi</h2>
                    <p class="panel-desc">Menghitung kuadrat tiap skor lalu mengambil akar dari jumlah kuadrat setiap kolom kriteria.</p>
                </div>
                <span class="formula-box">pembagi_j = √(Σ x_ij²)</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            @foreach($calc['criteria'] as $c)
                                <th>{{ $c->code }}²</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['alternatives'] as $alt)
                            <tr>
                                <td class="mono-num">{{ $alt->code }}</td>
                                <td>{{ $alt->name }}</td>
                                @foreach($calc['criteria'] as $c)
                                    <td class="mono-num">{{ number_format($calc['squared_x'][$alt->id][$c->id], 0, '.', '') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr style="background: var(--bg-plate-subtle); font-weight: 700;">
                            <td colspan="2">Jumlah Kuadrat (Σ Xij²)</td>
                            @foreach($calc['criteria'] as $c)
                                <td class="mono-num">{{ number_format($calc['denominators'][$c->id]['sum_squares'], 0, '.', '') }}</td>
                            @endforeach
                        </tr>
                        <tr style="background: var(--teal-tint); font-weight: 700; color: var(--teal);">
                            <td colspan="2">Pembagi Normalisasi √(Σ Xij²)</td>
                            @foreach($calc['criteria'] as $c)
                                <td class="mono-num">{{ number_format($calc['denominators'][$c->id]['divisor'], 6, '.', '') }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 3 --}}
        <section id="langkah-3" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 3 · Matriks Keputusan Ternormalisasi (R)</h2>
                    <p class="panel-desc">Menyeragamkan skala antar kriteria dengan membagi setiap skor Xij terhadap pembagi normalisasi kolomnya.</p>
                </div>
                <span class="formula-box">r_ij = x_ij / √(Σ x_ij²)</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            @foreach($calc['criteria'] as $c)
                                <th>{{ $c->code }} (R)</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['alternatives'] as $alt)
                            <tr>
                                <td class="mono-num">{{ $alt->code }}</td>
                                <td>{{ $alt->name }}</td>
                                @foreach($calc['criteria'] as $c)
                                    <td class="mono-num">{{ number_format($calc['matrix_r'][$alt->id][$c->id], 6, '.', '') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 4 --}}
        <section id="langkah-4" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 4 · Matriks Ternormalisasi Terbobot (Y)</h2>
                    <p class="panel-desc">Mengalikan setiap elemen matriks ternormalisasi R dengan bobot preferensi Wj masing-masing kriteria.</p>
                </div>
                <span class="formula-box">y_ij = w_j × r_ij</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            @foreach($calc['criteria'] as $c)
                                <th>{{ $c->code }} (W={{ number_format($c->weight, 2) }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['alternatives'] as $alt)
                            <tr>
                                <td class="mono-num">{{ $alt->code }}</td>
                                <td>{{ $alt->name }}</td>
                                @foreach($calc['criteria'] as $c)
                                    <td class="mono-num">{{ number_format($calc['matrix_y'][$alt->id][$c->id], 6, '.', '') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 5 --}}
        <section id="langkah-5" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 5 · Solusi Ideal Positif (A+) dan Solusi Ideal Negatif (A-)</h2>
                    <p class="panel-desc">Kriteria Benefit mengambil MAX untuk A+ dan MIN untuk A-; kriteria Cost mengambil MIN untuk A+ dan MAX untuk A-.</p>
                </div>
                <span class="formula-box">A+ / A- per Atribut</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Simbol</th>
                            <th>Aturan Pengambilan</th>
                            @foreach($calc['criteria'] as $c)
                                <th>{{ $c->code }} ({{ ucfirst($c->attr_kind) }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="background: var(--emerald-tint);">
                            <td class="mono-num" style="font-weight: 700; color: var(--emerald-ink);">A+</td>
                            <td>Ideal Positif (Benefit=MAX, Cost=MIN)</td>
                            @foreach($calc['criteria'] as $c)
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($calc['ideal_plus'][$c->id], 6, '.', '') }}</td>
                            @endforeach
                        </tr>
                        <tr style="background: var(--copper-tint);">
                            <td class="mono-num" style="font-weight: 700; color: var(--copper-ink);">A-</td>
                            <td>Ideal Negatif (Benefit=MIN, Cost=MAX)</td>
                            @foreach($calc['criteria'] as $c)
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($calc['ideal_minus'][$c->id], 6, '.', '') }}</td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 6 --}}
        <section id="langkah-6" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 6 · Jarak ke Solusi Ideal Positif (Di+) dan Negatif (Di-)</h2>
                    <p class="panel-desc">Mengukur jarak Euclidean tiap alternatif terhadap vektor ideal A+ dan A-.</p>
                </div>
                <span class="formula-box">Di± = √Σ(y_ij - y_j±)²</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            <th>Σ (Yij - Aj+)²</th>
                            <th>Jarak Di+</th>
                            <th>Σ (Yij - Aj-)²</th>
                            <th>Jarak Di-</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['alternatives'] as $alt)
                            @php $d = $calc['distances'][$alt->id]; @endphp
                            <tr>
                                <td class="mono-num">{{ $alt->code }}</td>
                                <td style="font-weight: 600;">{{ $alt->name }}</td>
                                <td class="mono-num">{{ number_format($d['plus_sum_sq'], 8, '.', '') }}</td>
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($d['d_plus'], 6, '.', '') }}</td>
                                <td class="mono-num">{{ number_format($d['minus_sum_sq'], 8, '.', '') }}</td>
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($d['d_minus'], 6, '.', '') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Langkah 7 --}}
        <section id="langkah-7" class="panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Langkah 7 · Nilai Preferensi (Vi) dan Peringkat Akhir</h2>
                    <p class="panel-desc">{{ $calc['conclusion'] }}</p>
                </div>
                <span class="formula-box">Vi = Di- / (Di- + Di+)</span>
            </div>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Kode</th>
                            <th>Alternatif</th>
                            <th>Jarak Di+</th>
                            <th>Jarak Di-</th>
                            <th>Di- + Di+</th>
                            <th>Nilai Preferensi (Vi)</th>
                            <th>Persentase</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($calc['ranking'] as $row)
                            <tr class="{{ $row['is_winner'] ? 'is-winner-row' : '' }}">
                                <td class="mono-num" style="font-weight: 700;">#{{ $row['rank'] }}</td>
                                <td class="mono-num">{{ $row['alternative']->code }}</td>
                                <td style="font-weight: 600;">{{ $row['alternative']->name }}</td>
                                <td class="mono-num">{{ number_format($row['d_plus'], 6, '.', '') }}</td>
                                <td class="mono-num">{{ number_format($row['d_minus'], 6, '.', '') }}</td>
                                <td class="mono-num">{{ number_format($row['d_sum'], 6, '.', '') }}</td>
                                <td class="mono-num" style="font-weight: 700;">{{ number_format($row['vi'], 6, '.', '') }}</td>
                                <td class="mono-num">{{ number_format($row['percentage'], 2, '.', '') }}%</td>
                                <td>
                                    @if($row['is_winner'])
                                        <span class="badge badge-valid">{{ $row['status_label'] }}</span>
                                    @else
                                        <span class="badge badge-neutral">{{ $row['status_label'] }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
@endsection
