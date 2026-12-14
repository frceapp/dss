<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPK TOPSIS · Sistem Pendukung Keputusan')</title>
    <link rel="stylesheet" href="{{ asset('css/topsis.css') }}">
</head>
<body>
<div class="app-shell">
    <div id="railBackdrop" class="rail-backdrop" aria-hidden="true"></div>

    <header class="mobile-bar">
        <div style="display: flex; align-items: center; gap: 0.625rem;">
            <span class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                </svg>
            </span>
            <div>
                <div class="brand-title">SPK TOPSIS</div>
                <div class="brand-sub">Sistem Pendukung Keputusan</div>
            </div>
        </div>
        <button id="mobileMenuBtn" type="button" class="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="appRail">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
            <span>Menu</span>
        </button>
    </header>

    <aside id="appRail" class="rail" aria-label="Navigasi Utama">
        <div>
            <a href="{{ route('dss.dashboard') }}" class="rail-brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </span>
                <div>
                    <div class="brand-title">SPK TOPSIS</div>
                    <div class="brand-sub">Sistem Pendukung Keputusan</div>
                </div>
            </a>

            @if(isset($allStudies) && $allStudies->isNotEmpty())
                <div class="study-switcher">
                    <label for="studySwitchSelect">Studi Kasus Aktif</label>
                    <select id="studySwitchSelect" class="study-select" onchange="if(this.value){ const f=document.getElementById('studySwitchForm'); f.action=this.value; f.submit(); }">
                        @foreach($allStudies as $s)
                            <option value="{{ route('dss.studies.activate', $s) }}" @selected($activeStudy->id === $s->id)>
                                {{ $s->code }} · {{ \Illuminate\Support\Str::limit($s->title, 24) }}
                            </option>
                        @endforeach
                    </select>
                    <form id="studySwitchForm" method="POST" style="display:none">
                        @csrf
                    </form>
                </div>
            @endif

            <nav class="rail-groups" aria-label="Menu Terkelompok">
                <div>
                    <div class="rail-group-title">Analisis &amp; Simulasi</div>
                    <div class="rail-nav">
                        <a href="{{ route('dss.dashboard') }}" class="rail-link {{ request()->routeIs('dss.dashboard') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                                    <path d="m9 14 2 2 4-4"/>
                                </svg>
                                <span>Ringkasan &amp; Ranking</span>
                            </span>
                            <span class="rail-count">TOPSIS</span>
                        </a>

                        <a href="{{ route('dss.calculations.index') }}" class="rail-link {{ request()->routeIs('dss.calculations.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="4" y="2" width="16" height="20" rx="2"/>
                                    <line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="10" y2="10"/>
                                    <line x1="14" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="10" y2="14"/>
                                    <line x1="14" y1="14" x2="16" y2="14"/><line x1="8" y1="18" x2="16" y2="18"/>
                                </svg>
                                <span>Matriks 7 Langkah</span>
                            </span>
                            <span class="rail-count">7</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="rail-group-title">Kelola Data Master</div>
                    <div class="rail-nav">
                        <a href="{{ route('dss.studies.index') }}" class="rail-link {{ request()->routeIs('dss.studies.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                                </svg>
                                <span>Studi Kasus</span>
                            </span>
                            <span class="rail-count">{{ $studiesCount ?? 1 }}</span>
                        </a>

                        <a href="{{ route('dss.criteria.index') }}" class="rail-link {{ request()->routeIs('dss.criteria.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/>
                                    <line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/>
                                    <line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/>
                                    <line x1="2" y1="14" x2="6" y2="14"/><line x1="10" y1="8" x2="14" y2="8"/><line x1="18" y1="16" x2="22" y2="16"/>
                                </svg>
                                <span>Kriteria &amp; Bobot</span>
                            </span>
                            <span class="rail-count">{{ $criteriaCount ?? 0 }}</span>
                        </a>

                        <a href="{{ route('dss.alternatives.index') }}" class="rail-link {{ request()->routeIs('dss.alternatives.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/>
                                    <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                                </svg>
                                <span>Data Alternatif</span>
                            </span>
                            <span class="rail-count">{{ $alternativesCount ?? 0 }}</span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="rail-group-title">Referensi &amp; Cadangan</div>
                    <div class="rail-nav">
                        <a href="{{ route('dss.guide') }}" class="rail-link {{ request()->routeIs('dss.guide') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                                </svg>
                                <span>Panduan Metode TOPSIS</span>
                            </span>
                        </a>

                        <a href="{{ route('dss.migration.index') }}" class="rail-link {{ request()->routeIs('dss.migration.*') ? 'is-active' : '' }}">
                            <span class="rail-link-inner">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                                <span>Backup &amp; Pulihkan Data</span>
                            </span>
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <div class="rail-footer-meta">
            <strong>Metode TOPSIS</strong>
            <div>Skala Penilaian: 1 – 5</div>
            <div>Atribut: Cost &amp; Benefit</div>
        </div>
    </aside>

    <main class="main-area">
        <div class="content-wrap">
            <header class="page-header">
                <div class="page-header-text">
                    <h1 class="page-title">@yield('page_title')</h1>
                    @hasSection('page_subtitle')
                        <p class="page-subtitle">@yield('page_subtitle')</p>
                    @endif
                </div>

                <div class="page-actions">
                    @if(($weightValid ?? false) === true)
                        <span class="badge badge-valid badge-mono" title="Total bobot seluruh kriteria sudah tepat 100%">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            ΣWj = {{ number_format((float) ($totalWeight ?? 0), 2) }} ({{ number_format((float) ($weightPercent ?? 0), 0) }}% VALID)
                        </span>
                    @else
                        <a href="{{ route('dss.criteria.index') }}" class="badge badge-warn badge-mono" style="text-decoration: none;" title="Klik untuk menyesuaikan total bobot kriteria agar tepat 100%">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                            ΣWj = {{ number_format((float) ($totalWeight ?? 0), 4) }} ({{ number_format((float) ($weightPercent ?? 0), 2) }}%)
                        </a>
                    @endif

                    @yield('topbar_cta')
                </div>
            </header>

            @if(session('status'))
                <div class="alert alert-success" role="status">
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <div>
                        <strong>Periksa kembali input berikut:</strong>
                        <ul style="margin: 0.375rem 0 0 1.125rem; padding: 0;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if(($missingPairs ?? 0) > 0 && !request()->routeIs('dss.alternatives.*'))
                <div class="alert alert-warn">
                    <div>
                        Ada <strong>{{ $missingPairs }}</strong> sel penilaian alternatif yang belum diisi untuk kriteria terbaru.
                        Lengkapi nilai agar perhitungan TOPSIS akurat.
                    </div>
                    <a href="{{ route('dss.alternatives.index') }}" class="btn btn-sm btn-secondary">Lengkapi Sekarang</a>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<dialog id="confirmDeleteDialog" class="confirm-dialog">
    <h3 style="margin: 0 0 0.5rem; font-size: 1.0625rem;">Konfirmasi Penghapusan</h3>
    <p id="confirmDeleteMessage" style="margin: 0 0 1.25rem; font-size: 0.875rem; color: var(--text-body);"></p>
    <div style="display: flex; justify-content: flex-end; gap: 0.625rem;">
        <button type="button" id="confirmCancelBtn" class="btn btn-secondary">Batal</button>
        <button type="button" id="confirmProceedBtn" class="btn btn-danger-solid">Ya, Hapus</button>
    </div>
</dialog>

<script>
(function () {
    const rail = document.getElementById('appRail');
    const backdrop = document.getElementById('railBackdrop');
    const menuBtn = document.getElementById('mobileMenuBtn');

    function closeRail() {
        rail?.classList.remove('is-open');
        backdrop?.classList.remove('is-open');
        menuBtn?.setAttribute('aria-expanded', 'false');
    }

    menuBtn?.addEventListener('click', function () {
        const isOpen = rail?.classList.toggle('is-open');
        backdrop?.classList.toggle('is-open', Boolean(isOpen));
        menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    backdrop?.addEventListener('click', closeRail);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeRail();
    });
    rail?.querySelectorAll('a.rail-link').forEach(function (link) {
        link.addEventListener('click', closeRail);
    });

    document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('[data-toggle-target]');
        if (toggleBtn) {
            const targetId = toggleBtn.getAttribute('data-toggle-target');
            const target = document.getElementById(targetId);
            if (target) {
                const isHidden = target.hasAttribute('hidden');
                if (isHidden) {
                    target.removeAttribute('hidden');
                    toggleBtn.setAttribute('aria-expanded', 'true');
                } else {
                    target.setAttribute('hidden', '');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }
            }
        }
    });

    const dialog = document.getElementById('confirmDeleteDialog');
    const msgEl = document.getElementById('confirmDeleteMessage');
    const cancelBtn = document.getElementById('confirmCancelBtn');
    const proceedBtn = document.getElementById('confirmProceedBtn');
    let pendingForm = null;

    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.matches('[data-confirm]')) {
            e.preventDefault();
            pendingForm = form;
            msgEl.textContent = form.getAttribute('data-confirm');
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else if (window.confirm(msgEl.textContent)) {
                form.submit();
            }
        }
    });

    cancelBtn?.addEventListener('click', function () {
        pendingForm = null;
        dialog.close();
    });

    proceedBtn?.addEventListener('click', function () {
        if (pendingForm) {
            const targetForm = pendingForm;
            pendingForm = null;
            dialog.close();
            targetForm.submit();
        }
    });
})();
</script>
@stack('scripts')
</body>
</html>
