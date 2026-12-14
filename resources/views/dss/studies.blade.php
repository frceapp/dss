@extends('layouts.app')

@section('title', 'Studi Kasus · SPK TOPSIS')
@section('page_title', 'Daftar Studi Kasus Keputusan')
@section('page_subtitle', 'Kelola beberapa topik keputusan sekaligus (termasuk dataset Cloud Server dan dataset dummy tambahan) lalu aktifkan yang ingin dianalisis.')

@section('topbar_cta')
    <button type="button" class="btn btn-primary" data-toggle-target="newStudyDrawer" aria-expanded="false">
        + Buat Studi Kasus Baru
    </button>
@endsection

@section('content')
    <section id="newStudyDrawer" class="drawer-panel" hidden>
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Buat Studi Kasus TOPSIS Baru</h2>
                <p class="panel-desc">Anda dapat memulai studi kosong atau menyalin struktur kriteria dari studi aktif saat ini.</p>
            </div>
        </div>
        <form action="{{ route('dss.studies.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="field">
                <label for="newStudyTitle">Judul Studi Kasus</label>
                <input id="newStudyTitle" name="title" type="text" class="input" required placeholder="Misal: Pemilihan Lokasi Gudang Logistik">
            </div>
            <div class="field">
                <label for="newStudyCode">Kode Studi</label>
                <input id="newStudyCode" name="code" type="text" class="input mono-num" placeholder="Otomatis jika dikosongkan">
            </div>
            <div class="field">
                <label for="newStudySubject">Label Objek Alternatif</label>
                <input id="newStudySubject" name="subject_label" type="text" class="input" placeholder="Misal: Lokasi / Vendor / Kandidat">
            </div>
            <div class="field">
                <label for="newStudyTemplate">Struktur Awal Kriteria</label>
                <select id="newStudyTemplate" name="template_mode" class="select">
                    <option value="blank">Mulai Kosong (Tambah Kriteria Sendiri)</option>
                    <option value="copy_criteria">Salin Kriteria dari Studi Aktif</option>
                </select>
            </div>
            <div class="field is-full">
                <label for="newStudyDesc">Ringkasan Tujuan</label>
                <textarea id="newStudyDesc" name="description" rows="2" class="textarea" placeholder="Penjelasan singkat mengenai tujuan pengambilan keputusan."></textarea>
            </div>
            <div class="field is-full" style="flex-direction: row; gap: 0.75rem;">
                <button type="submit" class="btn btn-primary">Simpan &amp; Aktifkan Studi</button>
                <button type="button" class="btn btn-secondary" data-toggle-target="newStudyDrawer">Tutup</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Semua Studi Kasus Tersimpan ({{ $studiesList->count() }})</h2>
                <p class="panel-desc">Klik <strong>Aktifkan</strong> untuk beralih ke studi kasus lain, atau sunting informasi judul dan deskripsinya.</p>
            </div>
        </div>

        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul &amp; Keterangan</th>
                        <th>Kriteria</th>
                        <th>Alternatif</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($studiesList as $item)
                        @php $editId = 'edit-study-'.$item->id; @endphp
                        <tr class="{{ $item->is_active ? 'is-winner-row' : '' }}">
                            <td class="mono-num"><span class="badge badge-neutral badge-mono">{{ $item->code }}</span></td>
                            <td>
                                <div style="font-weight: 600;">{{ $item->title }}</div>
                                @if($item->author_note)
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $item->author_note }}</div>
                                @endif
                            </td>
                            <td class="mono-num">{{ $item->criteria_count }}</td>
                            <td class="mono-num">{{ $item->alternatives_count }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge badge-valid">Aktif</span>
                                @else
                                    <span class="badge badge-neutral">Tersedia</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 0.375rem; flex-wrap: wrap;">
                                    @if(!$item->is_active)
                                        <form action="{{ route('dss.studies.activate', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">Aktifkan</button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-secondary btn-sm" data-toggle-target="{{ $editId }}" aria-expanded="false">Ubah</button>
                                    @if($studiesList->count() > 1)
                                        <form action="{{ route('dss.studies.destroy', $item) }}" method="POST" data-confirm="Hapus studi kasus '{{ $item->title }}' beserta seluruh kriteria dan alternatif di dalamnya?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr id="{{ $editId }}" class="detail-row" hidden>
                            <td colspan="6">
                                <div class="detail-panel">
                                    <form action="{{ route('dss.studies.update', $item) }}" method="POST" class="form-grid">
                                        @csrf
                                        @method('PUT')
                                        <div class="field is-full">
                                            <label for="title-{{ $item->id }}">Judul Studi Kasus</label>
                                            <input id="title-{{ $item->id }}" name="title" type="text" class="input" required value="{{ $item->title }}">
                                        </div>
                                        <div class="field">
                                            <label for="subject-{{ $item->id }}">Label Objek Alternatif</label>
                                            <input id="subject-{{ $item->id }}" name="subject_label" type="text" class="input" value="{{ $item->subject_label }}">
                                        </div>
                                        <div class="field">
                                            <label for="author-{{ $item->id }}">Catatan Penulis / Dataset</label>
                                            <input id="author-{{ $item->id }}" name="author_note" type="text" class="input" value="{{ $item->author_note }}">
                                        </div>
                                        <div class="field is-full">
                                            <label for="desc-{{ $item->id }}">Deskripsi</label>
                                            <textarea id="desc-{{ $item->id }}" name="description" rows="2" class="textarea">{{ $item->description }}</textarea>
                                        </div>
                                        <div class="field is-full" style="flex-direction: row; gap: 0.5rem;">
                                            <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                                            <button type="button" class="btn btn-secondary btn-sm" data-toggle-target="{{ $editId }}">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
