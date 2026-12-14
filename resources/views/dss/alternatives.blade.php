@extends('layouts.app')

@section('title', 'Data Alternatif · SPK TOPSIS')
@section('page_title', 'Data Alternatif & Nilai Penilaian')
@section('page_subtitle', 'Tambah, ubah, atau hapus kandidat alternatif beserta data riilnya. Skor skala 1–5 dan ranking TOPSIS otomatis diperbarui.')

@section('topbar_cta')
    <a href="{{ route('dss.alternatives.create') }}" class="btn btn-primary">+ Tambah Alternatif Baru</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Daftar Alternatif ({{ $alternatives->count() }} dari {{ $alternativesCount }})</h2>
                <p class="panel-desc">Setiap sel menampilkan nilai riil yang Anda masukkan beserta skor hasil konversi (S1–S5) untuk matriks X.</p>
            </div>

            <form action="{{ route('dss.alternatives.index') }}" method="GET" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; max-width: 100%;">
                <input type="search" name="q" value="{{ $search }}" class="input input-sm" placeholder="Cari kode atau nama..." style="width: min(220px, 100%); flex: 1 1 180px;">
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                @if($search !== '')
                    <a href="{{ route('dss.alternatives.index') }}" class="btn btn-secondary btn-sm">Reset</a>
                @endif
            </form>
        </div>

        @if($alternatives->isEmpty())
            <div class="empty-state">
                <h3>{{ $search !== '' ? 'Tidak Ada Alternatif yang Cocok' : 'Belum Ada Data Alternatif' }}</h3>
                <p>
                    {{ $search !== ''
                        ? 'Coba kata kunci lain atau hapus pencarian untuk menampilkan semua alternatif.'
                        : 'Tambahkan minimal 2 alternatif kandidat agar metode TOPSIS dapat membandingkan dan menentukan peringkat terbaik.' }}
                </p>
                <a href="{{ route('dss.alternatives.create') }}" class="btn btn-primary">+ Tambah Alternatif</a>
            </div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Kode</th>
                            <th>Nama Alternatif</th>
                            @foreach($criteria as $crit)
                                <th>
                                    {{ $crit->code }}
                                    <span style="font-weight: 400; color: var(--text-muted);">({{ $crit->unit_label ?: strtoupper($crit->attr_kind) }})</span>
                                </th>
                            @endforeach
                            <th>Nilai Vi</th>
                            <th>Aksi CRUD</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatives as $alt)
                            @php $rankInfo = $rankingByAltId[$alt->id] ?? null; @endphp
                            <tr class="{{ ($rankInfo['is_winner'] ?? false) ? 'is-winner-row' : '' }}">
                                <td class="mono-num" style="font-weight: 700;">
                                    #{{ $rankInfo['rank'] ?? '-' }}
                                </td>
                                <td class="mono-num"><span class="badge badge-neutral badge-mono">{{ $alt->code }}</span></td>
                                <td>
                                    <div style="font-weight: 600;">{{ $alt->name }}</div>
                                    @if($alt->spec_summary)
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $alt->spec_summary }}</div>
                                    @endif
                                </td>
                                @foreach($criteria as $crit)
                                    @php $cell = $calc['matrix_x'][$alt->id][$crit->id] ?? null; @endphp
                                    <td>
                                        @if(!$cell || $cell['missing'])
                                            <span class="badge badge-warn">Belum diisi</span>
                                        @else
                                            <div class="mono-num" style="font-size: 0.8125rem;">
                                                {{ $cell['raw_text'] ?: ($cell['raw_number'] ?? 'Manual') }}
                                            </div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">
                                                Skor: <strong class="mono-num">{{ $cell['score'] }}</strong>
                                                @if($cell['is_manual']) (Manual) @endif
                                            </div>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="mono-num" style="font-weight: 700;">
                                    {{ isset($rankInfo['vi']) ? number_format($rankInfo['vi'], 4, '.', '') : '-' }}
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.375rem; flex-wrap: wrap;">
                                        <a href="{{ route('dss.alternatives.edit', $alt) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                        <form action="{{ route('dss.alternatives.destroy', $alt) }}" method="POST" data-confirm="Hapus alternatif {{ $alt->code }} ({{ $alt->name }})?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
