<style>
    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.675rem 1rem;
        border-radius: 0.75rem;
        transition: all 0.2s ease;
        margin-bottom: 0.125rem;
        position: relative;
    }

    .nav-link-active {
        background-color: rgba(255, 255, 255, 0.2) !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        color: #ffffff !important;
        font-weight: 700;
        backdrop-filter: blur(4px);
    }

    .nav-link-inactive {
        color: rgba(255, 255, 255, 0.85);
        font-weight: 600;
    }

    .nav-link-inactive:hover {
        background-color: #344767;
        /* Dark Gray Hover */
        color: #ffffff !important;
        box-shadow: 0 4px 12px 0 rgba(0, 0, 0, 0.2);
    }

    .nav-icon-container {
        width: 32px;
        height: 32px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .nav-link-active .nav-icon-container {
        background-color: #ffffff;
        color: #ee2d24 !important;
        /* Red icon for active link */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .nav-link:not(.nav-link-active) .nav-icon-container {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }

    .nav-icon {
        width: 14px;
        height: 14px;
    }

    .nav-text {
        font-size: 0.875rem;
        margin-left: 0.75rem;
        transition: all 0.2s ease;
    }

    /* Dropdown parent menu icon container styling */
    .nav-link-inactive .nav-icon-container {
        background-color: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }

    .section-title {
        padding: 1.5rem 1rem 0.5rem 1.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .sidebar-collapsed .nav-link {
        justify-content: center;
        padding: 0.675rem 0;
    }

    .sidebar-collapsed .nav-text,
    .sidebar-collapsed .section-title,
    .sidebar-collapsed .dropdown-arrow,
    .sidebar-collapsed .nav-badge {
        display: none;
    }

    .sidebar-collapsed .nav-link-active {
        width: 48px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Hybrid Submenu Styles */
    .submenu-dropdown {
        position: relative;
    }

    /* Inline Card Submenu (Expanded Sidebar) */
    .submenu-card {
        margin: 0.5rem 0.5rem 0.75rem 0.5rem;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border-radius: 0.875rem;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .submenu-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 0.75rem;
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.8);
        border-radius: 0.5rem;
        transition: all 0.15s ease;
    }

    .submenu-item:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
    }

    .submenu-item-active {
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-weight: 600;
    }

    .submenu-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.4);
        flex-shrink: 0;
    }

    .submenu-item-active .submenu-dot {
        background: #ffffff;
    }

    /* Flyout Submenu (Collapsed Sidebar) - Fixed positioning to avoid overflow */
    .submenu-flyout {
        position: fixed;
        left: 5.5rem;
        min-width: 160px;
        background: #344767;
        border-radius: 0.75rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
        padding: 0.5rem;
        opacity: 0;
        visibility: hidden;
        transition: all 0.2s ease;
        z-index: 9999;
        pointer-events: none;
    }

    /* Invisible bridge to maintain hover when moving from trigger to flyout */
    .submenu-flyout::before {
        content: '';
        position: absolute;
        left: -1.5rem;
        top: 0;
        width: 1.5rem;
        height: 100%;
        background: transparent;
    }

    .submenu-flyout-title {
        padding: 0.5rem 0.75rem 0.375rem;
        font-size: 0.65rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.5);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Show flyout on hover when collapsed */
    .sidebar-collapsed .submenu-dropdown:hover .submenu-flyout {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    /* Hide inline card when collapsed */
    .sidebar-collapsed .submenu-card {
        display: none;
    }

    /* Show flyout only when collapsed */
    .submenu-flyout {
        display: none;
    }

    .sidebar-collapsed .submenu-flyout {
        display: block;
    }
</style>

@php
    $navActiveRoleName = session('active_role') ?: auth()->user()?->getRoleNames()->first();
    $activeRoleCanViewErapor = false;
    if ($navActiveRoleName && auth()->check()) {
        $activeRoleModel = \Spatie\Permission\Models\Role::where('name', $navActiveRoleName)->first();
        $activeRoleCanViewErapor = $activeRoleModel ? $activeRoleModel->hasPermissionTo('view erapor') : false;
    }
@endphp
@if($activeRoleCanViewErapor && $navActiveRoleName !== 'Kepala Sekolah')
    <div class="section-title">e-Rapor</div>
    <li>
        <a href="{{ route('erapor.index') }}" title="e-Rapor SISFO"
            class="nav-link {{ request()->routeIs('erapor.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">e-Rapor SISFO</span>
        </a>
    </li>
@endif

{{-- ============================================================ --}}
{{-- MODUL LINTAS PERAN: ANGGARAN (RAB) & KEUANGAN --}}
{{-- ============================================================ --}}
@if(auth()->check() && strtolower((string)($navActiveRoleName ?? '')) !== 'siswa')
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('rab.*', 'keuangan.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button type="button" @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('rab.*', 'keuangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="nav-text">Anggaran (RAB)</span>
                <span class="nav-badge bg-rose-500/20 text-rose-300 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">BARU</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        @php
            $userActiveRole = strtolower((string)($navActiveRoleName ?? ''));
            $isKeuanganOrSuperAdmin = in_array($userActiveRole, ['super admin', 'keuangan', 'kaur keuangan', 'bendahara', 'kepala sekolah'], true);
        @endphp
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('rab.index') }}" class="submenu-item {{ request()->routeIs('rab.index', 'rab.create', 'rab.edit', 'rab.show', 'rab.realisasi.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Usulan RAB &amp; Realisasi</a>
            @if($isKeuanganOrSuperAdmin)
                <a href="{{ route('keuangan.rab.index') }}" class="submenu-item {{ request()->routeIs('keuangan.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Verifikasi Keuangan</a>
            @endif
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Anggaran (RAB)</div>
            <a href="{{ route('rab.index') }}" class="submenu-item {{ request()->routeIs('rab.index', 'rab.create', 'rab.edit', 'rab.show', 'rab.realisasi.*') ? 'submenu-item-active' : '' }}">Usulan RAB &amp; Realisasi</a>
            @if($isKeuanganOrSuperAdmin)
                <a href="{{ route('keuangan.rab.index') }}" class="submenu-item {{ request()->routeIs('keuangan.*') ? 'submenu-item-active' : '' }}">Verifikasi Keuangan</a>
            @endif
        </div>
    </li>
@endif



{{-- ============================================================ --}}
{{-- ROLE: SUPER ADMIN --}}
{{-- ============================================================ --}}
@role('Super Admin')
@if(session('active_role') == 'Super Admin')

    <div class="section-title">Menu Utama</div>
    <li>
        <a href="{{ route('super-admin.dashboard.index') }}" title="Dashboard Super Admin"
            class="nav-link {{ request()->routeIs('super-admin.dashboard.index') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg></div>
            <span class="nav-text">Dashboard Super Admin</span>
        </a>
    </li>
    <li>
        <a href="{{ route('buku-induk.index') }}" title="Buku Induk Siswa"
            class="nav-link {{ request()->routeIs('buku-induk.*', 'wali-kelas.buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                </svg></div>
            <span class="nav-text">Buku Induk Siswa</span>
        </a>
    </li>
    <li>
        <a href="{{ route('kurikulum.leger-buku-induk.index') }}" title="Leger Nilai Buku Induk (e-Rapor)"
            class="nav-link {{ request()->routeIs('kurikulum.leger-buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg></div>
            <span class="nav-text">Leger Buku Induk</span>
        </a>
    </li>

    {{-- GRUP: AKADEMIK & PKL --}}
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('hubin.*', 'monitoring.bimbingan-laporan.*', 'super-admin.repository.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('hubin.*', 'monitoring.bimbingan-laporan.*', 'super-admin.repository.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <span class="nav-text">Akademik & PKL</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('hubin.industri.index') }}" class="submenu-item {{ request()->routeIs('hubin.industri.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Industri Kerjasama</a>
            <a href="{{ route('hubin.rombel-pkl.index') }}" class="submenu-item {{ request()->routeIs('hubin.rombel-pkl.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Rombel PKL</a>
            <a href="{{ route('hubin.rapor-pkl.index') }}" class="submenu-item {{ request()->routeIs('hubin.rapor-pkl.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Rapor PKL</a>
            <a href="{{ route('monitoring.bimbingan-laporan.index') }}" class="submenu-item {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring Bimbingan PKL</a>
            <a href="{{ route('super-admin.repository.index') }}" class="submenu-item {{ request()->routeIs('super-admin.repository.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Repository Praktikum</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Akademik & PKL</div>
            <a href="{{ route('hubin.industri.index') }}" class="submenu-item {{ request()->routeIs('hubin.industri.*') ? 'submenu-item-active' : '' }}">Industri Kerjasama</a>
            <a href="{{ route('hubin.rombel-pkl.index') }}" class="submenu-item {{ request()->routeIs('hubin.rombel-pkl.*') ? 'submenu-item-active' : '' }}">Rombel PKL</a>
            <a href="{{ route('hubin.rapor-pkl.index') }}" class="submenu-item {{ request()->routeIs('hubin.rapor-pkl.*') ? 'submenu-item-active' : '' }}">Rapor PKL</a>
            <a href="{{ route('monitoring.bimbingan-laporan.index') }}" class="submenu-item {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}">Monitoring Bimbingan PKL</a>
            <a href="{{ route('super-admin.repository.index') }}" class="submenu-item {{ request()->routeIs('super-admin.repository.*') ? 'submenu-item-active' : '' }}">Repository Praktikum</a>
        </div>
    </li>

    {{-- GRUP: SARANA & PRASARANA --}}
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('super-admin.asset-report-qrs.*', 'super-admin.asset-reports.*', 'super-admin.cctv.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('super-admin.asset-report-qrs.*', 'super-admin.asset-reports.*', 'super-admin.cctv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <span class="nav-text">Sarana & Prasarana</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('super-admin.asset-report-qrs.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-report-qrs.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>QR Laporan Aset</a>
            <a href="{{ route('super-admin.asset-reports.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-reports.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Laporan Aduan Aset</a>
            <a href="{{ route('super-admin.cctv.index') }}" class="submenu-item {{ request()->routeIs('super-admin.cctv.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring CCTV</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Sarana & Prasarana</div>
            <a href="{{ route('super-admin.asset-report-qrs.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-report-qrs.*') ? 'submenu-item-active' : '' }}">QR Laporan Aset</a>
            <a href="{{ route('super-admin.asset-reports.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-reports.*') ? 'submenu-item-active' : '' }}">Laporan Aduan Aset</a>
            <a href="{{ route('super-admin.cctv.index') }}" class="submenu-item {{ request()->routeIs('super-admin.cctv.*') ? 'submenu-item-active' : '' }}">Monitoring CCTV</a>
        </div>
    </li>

    {{-- GRUP: PRESENSI & FINGERPRINT --}}
    @include('shared.fingerprint-saya-nav-link')
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('fingerprint.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('fingerprint.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm0 0v9m-5-7.5c-1.657 0-3 1.343-3 3V20m16 0v-4.5c0-1.657-1.343-3-3-3" />
                    </svg></div>
                <span class="nav-text">Presensi Fingerprint</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mesin Fingerprint</a>
            <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Seting Waktu</a>
            <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mapping Pegawai</a>
            <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Log Absensi</a>
            <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring Absensi</a>
            <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Analisa Kehadiran</a>
            <a href="{{ route('fingerprint.reports.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.reports.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Laporan Kehadiran</a>
            <a href="{{ route('fingerprint.manual-attendances') }}" class="submenu-item {{ request()->routeIs('fingerprint.manual-attendances', 'fingerprint.manual-attendances.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Koreksi Absensi</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Presensi Fingerprint</div>
            <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}">Mesin Fingerprint</a>
            <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}">Seting Waktu</a>
            <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}">Mapping Pegawai</a>
            <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}">Log Absensi</a>
            <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}">Monitoring Absensi</a>
            <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}">Analisa Kehadiran</a>
            <a href="{{ route('fingerprint.reports.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.reports.*') ? 'submenu-item-active' : '' }}">Laporan Kehadiran</a>
            <a href="{{ route('fingerprint.manual-attendances') }}" class="submenu-item {{ request()->routeIs('fingerprint.manual-attendances', 'fingerprint.manual-attendances.*') ? 'submenu-item-active' : '' }}">Koreksi Absensi</a>
        </div>
    </li>

    {{-- GRUP: KOMUNIKASI, AI & KONTEN --}}
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('super-admin.whatsapp-gateway.*', 'super-admin.telegram-bots.*', 'super-admin.stella-ai.*', 'super-admin.berita.*', 'super-admin.berita-comments.*', 'super-admin.landing-page.*', 'super-admin.landing-popup.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('super-admin.whatsapp-gateway.*', 'super-admin.telegram-bots.*', 'super-admin.stella-ai.*', 'super-admin.berita.*', 'super-admin.berita-comments.*', 'super-admin.landing-page.*', 'super-admin.landing-popup.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                </div>
                <span class="nav-text">Komunikasi & Media</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('super-admin.whatsapp-gateway.index') }}" class="submenu-item {{ request()->routeIs('super-admin.whatsapp-gateway.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Gateway WhatsApp</a>
            <a href="{{ route('super-admin.telegram-bots.index') }}" class="submenu-item {{ request()->routeIs('super-admin.telegram-bots.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Telegram Bot</a>
            <a href="{{ route('super-admin.stella-ai.settings') }}" class="submenu-item {{ request()->routeIs('super-admin.stella-ai.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Stella AI Settings</a>
            <a href="{{ route('super-admin.berita.index') }}" class="submenu-item {{ request()->routeIs('super-admin.berita.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Kelola Berita</a>
            <a href="{{ route('super-admin.berita-comments.index') }}" class="submenu-item {{ request()->routeIs('super-admin.berita-comments.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Moderasi Komentar</a>
            <a href="{{ route('super-admin.landing-page.index') }}" class="submenu-item {{ request()->routeIs('super-admin.landing-page.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Landing Page</a>
            <a href="{{ route('super-admin.landing-popup.edit') }}" class="submenu-item {{ request()->routeIs('super-admin.landing-popup.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Popup Halaman Utama</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Komunikasi & Media</div>
            <a href="{{ route('super-admin.whatsapp-gateway.index') }}" class="submenu-item {{ request()->routeIs('super-admin.whatsapp-gateway.*') ? 'submenu-item-active' : '' }}">Gateway WhatsApp</a>
            <a href="{{ route('super-admin.telegram-bots.index') }}" class="submenu-item {{ request()->routeIs('super-admin.telegram-bots.*') ? 'submenu-item-active' : '' }}">Telegram Bot</a>
            <a href="{{ route('super-admin.stella-ai.settings') }}" class="submenu-item {{ request()->routeIs('super-admin.stella-ai.*') ? 'submenu-item-active' : '' }}">Stella AI Settings</a>
            <a href="{{ route('super-admin.berita.index') }}" class="submenu-item {{ request()->routeIs('super-admin.berita.*') ? 'submenu-item-active' : '' }}">Kelola Berita</a>
            <a href="{{ route('super-admin.berita-comments.index') }}" class="submenu-item {{ request()->routeIs('super-admin.berita-comments.*') ? 'submenu-item-active' : '' }}">Moderasi Komentar</a>
            <a href="{{ route('super-admin.landing-page.index') }}" class="submenu-item {{ request()->routeIs('super-admin.landing-page.*') ? 'submenu-item-active' : '' }}">Landing Page</a>
            <a href="{{ route('super-admin.landing-popup.edit') }}" class="submenu-item {{ request()->routeIs('super-admin.landing-popup.*') ? 'submenu-item-active' : '' }}">Popup Halaman Utama</a>
        </div>
    </li>

    {{-- GRUP: OSIS & PEMILIHAN KETUA OSIS --}}
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('osis.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('osis.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <span class="nav-text">OSIS & E-Voting</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('osis.dashboard.index') }}" class="submenu-item {{ request()->routeIs('osis.dashboard.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Dashboard OSIS</a>
            <a href="{{ route('osis.profile.edit') }}" class="submenu-item {{ request()->routeIs('osis.profile.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Profil & Info OSIS</a>
            <a href="{{ route('osis.pengurus.index') }}" class="submenu-item {{ request()->routeIs('osis.pengurus.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Pengurus OSIS</a>
            <a href="{{ route('osis.agenda.index') }}" class="submenu-item {{ request()->routeIs('osis.agenda.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Agenda & Kegiatan</a>
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Kandidat Paslon</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold"><span class="submenu-dot bg-amber-400"></span>Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold"><span class="submenu-dot bg-cyan-400"></span>Layar Live Count ↗</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">OSIS & E-Voting</div>
            <a href="{{ route('osis.dashboard.index') }}" class="submenu-item {{ request()->routeIs('osis.dashboard.*') ? 'submenu-item-active' : '' }}">Dashboard OSIS</a>
            <a href="{{ route('osis.profile.edit') }}" class="submenu-item {{ request()->routeIs('osis.profile.*') ? 'submenu-item-active' : '' }}">Profil & Info OSIS</a>
            <a href="{{ route('osis.pengurus.index') }}" class="submenu-item {{ request()->routeIs('osis.pengurus.*') ? 'submenu-item-active' : '' }}">Pengurus OSIS</a>
            <a href="{{ route('osis.agenda.index') }}" class="submenu-item {{ request()->routeIs('osis.agenda.*') ? 'submenu-item-active' : '' }}">Agenda & Kegiatan</a>
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}">Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}">Kandidat Paslon</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}">DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}">Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}">Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold">Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold">Layar Live Count ↗</a>
        </div>
    </li>

    {{-- GRUP: PUSAT SISTEM & MASTER DATA --}}
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('users.*', 'admin.roles.*', 'super-admin.permissions.*', 'super-admin.role-menus.*', 'master-data.tahun-pelajaran.*', 'super-admin.spmb-fees.*', 'super-admin.sso-applications.*', 'super-admin.google-workspace.*', 'super-admin.asset-sync.*', 'kesiswaan.database.*', 'super-admin.settings', 'super-admin.system-update.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('users.*', 'admin.roles.*', 'super-admin.permissions.*', 'super-admin.role-menus.*', 'master-data.tahun-pelajaran.*', 'super-admin.spmb-fees.*', 'super-admin.sso-applications.*', 'super-admin.google-workspace.*', 'super-admin.asset-sync.*', 'kesiswaan.database.*', 'super-admin.settings', 'super-admin.system-update.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="nav-text">Pusat Sistem & Master</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            @can('view users')
                <a href="{{ route('users.index') }}" class="submenu-item {{ request()->routeIs('users.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Manajemen Pengguna</a>
            @endcan
            @can('view roles')
                <a href="{{ route('admin.roles.index') }}" class="submenu-item {{ request()->routeIs('admin.roles.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Manajemen Role</a>
            @endcan
            @can('manage permissions')
                <a href="{{ route('super-admin.permissions.index') }}" class="submenu-item {{ request()->routeIs('super-admin.permissions.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Hak Akses</a>
            @endcan
            <a href="{{ route('super-admin.role-menus.index') }}" class="submenu-item {{ request()->routeIs('super-admin.role-menus.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Pengaturan Menu</a>
            @can('manage tahun pelajaran')
                <a href="{{ route('master-data.tahun-pelajaran.index') }}" class="submenu-item {{ request()->routeIs('master-data.tahun-pelajaran.index') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Tahun Pelajaran</a>
            @endcan
            <a href="{{ route('super-admin.spmb-fees.index') }}" class="submenu-item {{ request()->routeIs('super-admin.spmb-fees.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Pembiayaan SPMB</a>
            <a href="{{ route('super-admin.sso-applications.index') }}" class="submenu-item {{ request()->routeIs('super-admin.sso-applications.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Aplikasi SSO</a>
            <a href="{{ route('super-admin.google-workspace.index') }}" class="submenu-item {{ request()->routeIs('super-admin.google-workspace.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Google Workspace</a>
            @can('manage settings')
                <a href="{{ route('super-admin.asset-sync.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-sync.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Sinkronisasi Aset</a>
                <a href="{{ route('super-admin.settings') }}" class="submenu-item {{ request()->routeIs('super-admin.settings') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Konfigurasi Aplikasi</a>
            @endcan
            @can('manage database maintenance')
                <a href="{{ route('kesiswaan.database.index') }}" class="submenu-item {{ request()->routeIs('kesiswaan.database.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Database (Safe Backup)</a>
            @endcan
            <a href="{{ route('super-admin.system-update.index') }}" class="submenu-item {{ request()->routeIs('super-admin.system-update.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>System Update (Git)</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Pusat Sistem & Master</div>
            @can('view users')
                <a href="{{ route('users.index') }}" class="submenu-item {{ request()->routeIs('users.*') ? 'submenu-item-active' : '' }}">Manajemen Pengguna</a>
            @endcan
            @can('view roles')
                <a href="{{ route('admin.roles.index') }}" class="submenu-item {{ request()->routeIs('admin.roles.*') ? 'submenu-item-active' : '' }}">Manajemen Role</a>
            @endcan
            @can('manage permissions')
                <a href="{{ route('super-admin.permissions.index') }}" class="submenu-item {{ request()->routeIs('super-admin.permissions.*') ? 'submenu-item-active' : '' }}">Hak Akses</a>
            @endcan
            <a href="{{ route('super-admin.role-menus.index') }}" class="submenu-item {{ request()->routeIs('super-admin.role-menus.*') ? 'submenu-item-active' : '' }}">Pengaturan Menu</a>
            @can('manage tahun pelajaran')
                <a href="{{ route('master-data.tahun-pelajaran.index') }}" class="submenu-item {{ request()->routeIs('master-data.tahun-pelajaran.index') ? 'submenu-item-active' : '' }}">Tahun Pelajaran</a>
            @endcan
            <a href="{{ route('super-admin.spmb-fees.index') }}" class="submenu-item {{ request()->routeIs('super-admin.spmb-fees.*') ? 'submenu-item-active' : '' }}">Pembiayaan SPMB</a>
            <a href="{{ route('kaur-spmb.jadwal-piket.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.jadwal-piket.*') ? 'submenu-item-active' : '' }}">Jadwal Piket SPMB</a>
            <a href="{{ route('kaur-spmb.absensi.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.absensi.*') ? 'submenu-item-active' : '' }}">Kelola Absensi Piket SPMB</a>
            <a href="{{ route('kaur-spmb.administrasi.berita-acara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.berita-acara.*') ? 'submenu-item-active' : '' }}">Berita Acara SPMB</a>
            <a href="{{ route('kaur-spmb.administrasi.peserta-seleksi.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.peserta-seleksi.*') ? 'submenu-item-active' : '' }}">Daftar Seleksi Peserta SPMB</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-wawancara.*') ? 'submenu-item-active' : '' }}">Setting Instrumen Wawancara</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-buta-warna.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-buta-warna.*') ? 'submenu-item-active' : '' }}">Instrumen Tes Buta Warna</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-baca-quran.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-baca-quran.*') ? 'submenu-item-active' : '' }}">Instrumen Tes Baca Al-Qur'an</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-tpa.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-tpa.*') ? 'submenu-item-active' : '' }}">Instrumen Tes Potensi Akademik (TPA)</a>
            <a href="{{ route('kaur-spmb.administrasi.hasil-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.hasil-wawancara.*') ? 'submenu-item-active' : '' }}">Hasil Wawancara SPMB</a>
            <a href="{{ route('super-admin.sso-applications.index') }}" class="submenu-item {{ request()->routeIs('super-admin.sso-applications.*') ? 'submenu-item-active' : '' }}">Aplikasi SSO</a>
            <a href="{{ route('super-admin.google-workspace.index') }}" class="submenu-item {{ request()->routeIs('super-admin.google-workspace.*') ? 'submenu-item-active' : '' }}">Google Workspace</a>
            @can('manage settings')
                <a href="{{ route('super-admin.asset-sync.index') }}" class="submenu-item {{ request()->routeIs('super-admin.asset-sync.*') ? 'submenu-item-active' : '' }}">Sinkronisasi Aset</a>
                <a href="{{ route('super-admin.settings') }}" class="submenu-item {{ request()->routeIs('super-admin.settings') ? 'submenu-item-active' : '' }}">Konfigurasi Aplikasi</a>
            @endcan
            @can('manage database maintenance')
                <a href="{{ route('kesiswaan.database.index') }}" class="submenu-item {{ request()->routeIs('kesiswaan.database.*') ? 'submenu-item-active' : '' }}">Database (Safe Backup)</a>
            @endcan
            <a href="{{ route('super-admin.system-update.index') }}" class="submenu-item {{ request()->routeIs('super-admin.system-update.*') ? 'submenu-item-active' : '' }}">System Update (Git)</a>
        </div>
    </li>

    <div class="section-title">Layanan Digital &amp; Display</div>
    <li>
        <a href="{{ route('smart-tv.index') }}"
            class="nav-link {{ request()->routeIs('smart-tv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="nav-text">Display Smart TV &amp; Mading</span>
        </a>
    </li>
@endif
@endrole

@if(in_array(session('active_role'), ['TPA', 'KAUR SDM']))
    <div class="section-title">Layanan Pegawai</div>
    <li>
        <a href="{{ route('guru.izin.index') }}"
            class="nav-link {{ request()->routeIs('guru.izin.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Pengajuan Izin Pegawai</span>
        </a>
    </li>
    @if(auth()->check() && (auth()->user()->isSpmbPiketOfficer() || auth()->user()->hasRole('Super Admin')))
        <li>
            <a href="{{ route('guru.spmb-piket.absensi.index') }}"
                class="nav-link {{ request()->routeIs('guru.spmb-piket.absensi.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <span class="nav-text">Absensi Piket SPMB</span>
            </a>
        </li>
    @endif
@endif

{{-- ============================================================ --}}
{{-- ROLE: KEPALA SEKOLAH (MONITORING / READ-ONLY) --}}
{{-- ============================================================ --}}
@role('Kepala Sekolah')
@if(session('active_role') == 'Kepala Sekolah')
    <div class="section-title">Monitoring Eksekutif</div>
    <li>
        <a href="{{ route('kepala-sekolah.dashboard.index') }}" title="Dashboard Eksekutif"
            class="nav-link {{ request()->routeIs('kepala-sekolah.dashboard.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V9m5 10V5m5 14v-7m5 7V3M3 19h18" />
                </svg>
            </div>
            <span class="nav-text">Dashboard Eksekutif</span>
        </a>
    </li>
    <li>
        <a href="{{ route('okr.index') }}" title="Perkembangan Seluruh Unit"
            class="nav-link {{ request()->routeIs('okr.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="nav-text">Perkembangan Unit</span>
        </a>
    </li>
    <li>
        <a href="{{ route('monitoring.bimbingan-laporan.index') }}" title="Monitoring Bimbingan Laporan Prakerin"
            class="nav-link {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414A1 1 0 0117 7.414V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Monitoring Laporan Prakerin</span>
            <span class="nav-badge bg-rose-100 text-rose-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
        </a>
    </li>
    <li>
        <a href="{{ route('kepala-sekolah.ukk.monitoring-penguji.index') }}" title="Monitoring Penguji UKK"
            class="nav-link {{ request()->routeIs('kepala-sekolah.ukk.monitoring-penguji.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="nav-text">Monitoring Penguji UKK</span>
            <span class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">UKK</span>
        </a>
    </li>
    <li>
        <a href="{{ route('kepala-sekolah.ukk.rekap-nilai.index') }}" title="Rekap Nilai UKK"
            class="nav-link {{ request()->routeIs('kepala-sekolah.ukk.rekap-nilai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Rekap Nilai UKK</span>
            <span class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">UKK</span>
        </a>
    </li>
    <li>
        <a href="{{ route('kepala-sekolah.cbt-hasil.index') }}" title="Hasil Ujian CBT"
            class="nav-link {{ request()->routeIs('kepala-sekolah.cbt-hasil.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Hasil Ujian CBT</span>
            <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">CBT</span>
        </a>
    </li>

    <div class="section-title">Layanan Pimpinan</div>
    <li>
        <a href="{{ route('kepala-sekolah.persetujuan-izin-guru.index') }}"
            class="nav-link {{ request()->routeIs('kepala-sekolah.persetujuan-izin-guru.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <span class="nav-text">Persetujuan Izin Pegawai</span>
        </a>
    </li>
    <li>
        <a href="{{ route('tanda-tangan.index') }}"
            class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <span class="nav-text">Tanda Tangan Digital</span>
        </a>
    </li>
@endif
@endrole

@role('KAUR SARPRA')
@if(session('active_role') == 'KAUR SARPRA')
    <div class="section-title">Sarana & Prasarana</div>
    <li>
        <a href="{{ route('super-admin.asset-report-qrs.index') }}" title="QR Laporan Aset"
            data-kaur-sarpra-navigation
            class="nav-link {{ request()->routeIs('super-admin.asset-report-qrs.*', 'super-admin.asset-report-buildings.*', 'super-admin.asset-report-locations.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h6v6H3V3Zm12 0h6v6h-6V3ZM3 15h6v6H3v-6Zm12 0h2m4 0v2m-6 4h2m2-4h2v4h-4v-2" />
                </svg>
            </div>
            <span class="nav-text">QR Laporan Aset</span>
            <span class="nav-badge ml-auto rounded-full bg-cyan-100 px-1.5 py-0.5 text-[10px] font-black text-cyan-700">QR</span>
        </a>
    </li>
    <li>
        <a href="{{ route('super-admin.asset-reports.index') }}" title="Kelola Laporan Aset"
            class="nav-link {{ request()->routeIs('super-admin.asset-reports.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M9 8h2m-5-5h9l4 4v14H6V3Zm9 0v5h5" />
                </svg>
            </div>
            <span class="nav-text">Laporan Aset</span>
            <span class="nav-badge ml-auto rounded-full bg-amber-100 px-1.5 py-0.5 text-[10px] font-black text-amber-700">ADUAN</span>
        </a>
    </li>
    <li>
        <a href="{{ route('tanda-tangan.index') }}" title="Tanda Tangan Digital"
            class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <span class="nav-text">Tanda Tangan Digital</span>
        </a>
    </li>
@endif
@endrole

{{-- ============================================================ --}}
{{-- ROLE: SISWA --}}
{{-- ============================================================ --}}
@role('Siswa')
@if(session('active_role') == 'Siswa')

    <div class="section-title">Menu Utama</div>
    <li>
        <a href="{{ route('siswa.dashboard.index') }}"
            class="nav-link {{ request()->routeIs("siswa.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                </svg></div>
            <span class="nav-text">Dashboard Siswa</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.lms.index') }}"
            class="nav-link {{ request()->routeIs("siswa.lms.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg></div>
            <span class="nav-text">Ruang Belajar</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.ukk.index') }}"
            class="nav-link {{ request()->routeIs('siswa.ukk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Ujian UKK</span>
            <span class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">UKK</span>
        </a>
    </li>
    <li>
        <a href="{{ route('izin.index') }}"
            class="nav-link {{ request()->routeIs("izin.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
            <span class="nav-text">Riwayat Izin</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.izin-keluar-kelas.index') }}"
            class="nav-link {{ request()->routeIs("siswa.izin-keluar-kelas.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg></div>
            <span class="nav-text">Izin Keluar Kelas</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.riwayat-catatan.index') }}"
            class="nav-link {{ request()->routeIs("siswa.riwayat-catatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg></div>
            <span class="nav-text">Riwayat Catatan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.riwayat-keterlambatan.index') }}"
            class="nav-link {{ request()->routeIs("siswa.riwayat-keterlambatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
            <span class="nav-text">Riwayat Keterlambatan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.certificates.index') }}"
            class="nav-link {{ request()->routeIs("siswa.certificates.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
            </div>
            <span class="nav-text">Portofolio Sertifikat</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.showcase.index') }}"
            class="nav-link {{ request()->routeIs("siswa.showcase.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
            </div>
            <span class="nav-text">Pameran Karya</span>
        </a>
    </li>

    @if (Auth::user()->masterSiswa?->penempatan()->exists())
        {{-- Menu yang disembunyikan sementara (akan dikembangkan di kemudian hari) --}}
        {{--
        <li>
            <a href="{{ route('siswa.jurnal-prakerin.index') }}"
                class="nav-link {{ request()->routeIs("siswa.jurnal-prakerin.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg></div>
                <span class="nav-text">Jurnal Prakerin</span>
            </a>
        </li>
        <li>
            <a href="{{ route('siswa.prakerin-konsultasi.index') }}"
                class="nav-link {{ request()->routeIs("siswa.prakerin-konsultasi.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 4v-4z" />
                    </svg></div>
                <span class="nav-text">Konsultasi PKL</span>
            </a>
        </li>
        --}}
        <li>
            <a href="{{ route('siswa.bimbingan-laporan.index') }}"
                class="nav-link {{ request()->routeIs("siswa.bimbingan-laporan.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg></div>
                <span class="nav-text">Bimbingan Laporan Prakerin</span>
                <span class="nav-badge bg-rose-100 text-rose-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
            </a>
        </li>
    @endif

    <div class="section-title">Layanan BK</div>
    <li>
        <a href="{{ route('siswa.bk.index') }}"
            class="nav-link {{ request()->routeIs("siswa.bk.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg></div>
            <span class="nav-text">Konsultasi BK</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.chat.index') }}" title="Chat BK"
            class="nav-link justify-between {{ request()->routeIs('siswa.chat.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg></div>
                <span class="nav-text">Chat BK</span>
            </div>
            <template x-if="unreadChatCount > 0">
                <span class="nav-badge bg-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full"
                    x-text="unreadChatCount"></span>
            </template>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.kartu-pelajar.index') }}"
            class="nav-link {{ request()->routeIs("siswa.kartu-pelajar.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg></div>
            <span class="nav-text">Kartu Pelajar Digital</span>
            <span
                class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">NEW</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.dapodik.index') }}"
            class="nav-link {{ request()->routeIs("siswa.dapodik.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg></div>
            <span class="nav-text">Data Dapodik</span>
        </a>
    </li>
    <li>
        <a href="{{ route('siswa.pengumuman-kelulusan.index') }}"
            class="nav-link {{ request()->routeIs('siswa.pengumuman-kelulusan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
            </div>
            <span class="nav-text">Pengumuman Kelulusan</span>
            <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">XII</span>
        </a>
    </li>
@endif
@endrole

{{-- ============================================================ --}}
{{-- ROLE: WALI KELAS --}}
{{-- ============================================================ --}}
@can('view wali kelas dashboard')
@role('Wali Kelas')
@if(session('active_role') == 'Wali Kelas')
<div class="section-title">Menu Utama</div>
<li>
    <a href="{{ route('wali-kelas.dashboard.index') }}"
        class="nav-link {{ request()->routeIs("wali-kelas.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg></div>
        <span class="nav-text">Dashboard Wali</span>
    </a>
</li>
<li>
    <a href="{{ route('wali-kelas.buku-induk.index') }}"
        class="nav-link {{ request()->routeIs('wali-kelas.buku-induk.*', 'buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
            </svg></div>
        <span class="nav-text">Buku Induk Kelas</span>
    </a>
</li>
<li>
    <a href="{{ route('wali-kelas.pilketos.index') }}"
        class="nav-link {{ request()->routeIs('wali-kelas.pilketos.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg></div>
        <span class="nav-text">Monitoring Pilketos</span>
    </a>
</li>

{{-- GRUP: ADMINISTRASI & BINAAN --}}
<li class="submenu-dropdown"
    x-data="{ expanded: {{ request()->routeIs('wali-kelas.perizinan.*', 'monitoring-keterlambatan.*', 'monitoring.bimbingan-laporan.*', 'coaching-analytics.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
    @mouseenter="updateFlyoutPosition()">
    <button type="button" @click="expanded = !expanded"
        class="nav-link w-full justify-between text-left {{ request()->routeIs('wali-kelas.perizinan.*', 'monitoring-keterlambatan.*', 'monitoring.bimbingan-laporan.*', 'coaching-analytics.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="flex items-center">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Administrasi Binaan</span>
        </div>
        <svg :class="expanded ? 'rotate-180' : ''"
            class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    <div x-show="expanded" x-collapse class="submenu-card">
        @can('manage perizinan wali kelas')
            <a href="{{ route('wali-kelas.perizinan.index') }}"
                class="submenu-item {{ request()->routeIs('wali-kelas.perizinan.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>Persetujuan Izin
            </a>
        @endcan
        @can('view monitoring keterlambatan')
            <a href="{{ route('monitoring-keterlambatan.index') }}"
                class="submenu-item {{ request()->routeIs('monitoring-keterlambatan.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>Monitoring Terlambat
            </a>
        @endcan
        <a href="{{ route('monitoring.bimbingan-laporan.index') }}"
            class="submenu-item {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>Monitoring Bimbingan PKL
        </a>
        @can('view coaching analytics')
            <a href="{{ route('coaching-analytics.index') }}"
                class="submenu-item {{ request()->routeIs('coaching-analytics.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>Analisa Coaching
            </a>
        @endcan
    </div>
    <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
        <div class="submenu-flyout-title">Administrasi Binaan</div>
        @can('manage perizinan wali kelas')
            <a href="{{ route('wali-kelas.perizinan.index') }}"
                class="submenu-item {{ request()->routeIs('wali-kelas.perizinan.*') ? 'submenu-item-active' : '' }}">Persetujuan Izin</a>
        @endcan
        @can('view monitoring keterlambatan')
            <a href="{{ route('monitoring-keterlambatan.index') }}"
                class="submenu-item {{ request()->routeIs('monitoring-keterlambatan.*') ? 'submenu-item-active' : '' }}">Monitoring Terlambat</a>
        @endcan
        <a href="{{ route('monitoring.bimbingan-laporan.index') }}"
            class="submenu-item {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}">Monitoring Bimbingan PKL</a>
        @can('view coaching analytics')
            <a href="{{ route('coaching-analytics.index') }}"
                class="submenu-item {{ request()->routeIs('coaching-analytics.*') ? 'submenu-item-active' : '' }}">Analisa Coaching</a>
        @endcan
    </div>
</li>

{{-- GRUP: LAYANAN PEGAWAI --}}
<li class="submenu-dropdown"
    x-data="{ expanded: {{ request()->routeIs('absensi-saya.*', 'fingerprint-saya.*', 'tanda-tangan.*', 'notted.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
    @mouseenter="updateFlyoutPosition()">
    <button type="button" @click="expanded = !expanded"
        class="nav-link w-full justify-between text-left {{ request()->routeIs('absensi-saya.*', 'fingerprint-saya.*', 'tanda-tangan.*', 'notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="flex items-center">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <span class="nav-text">Layanan Pegawai</span>
        </div>
        <svg :class="expanded ? 'rotate-180' : ''"
            class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    <div x-show="expanded" x-collapse class="submenu-card">
        <a href="{{ route('absensi-saya.index') }}"
            class="submenu-item {{ request()->routeIs('absensi-saya.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>Absensi Saya (GPS)
        </a>
        <a href="{{ route('fingerprint-saya.index') }}"
            class="submenu-item {{ request()->routeIs('fingerprint-saya.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>Fingerprint Saya
        </a>
        <a href="{{ route('tanda-tangan.index') }}"
            class="submenu-item {{ request()->routeIs('tanda-tangan.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>Tanda Tangan Digital
        </a>
        <a href="{{ route('notted.landing') }}"
            class="submenu-item {{ request()->routeIs('notted.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>NOTTED Social
        </a>
    </div>
    <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
        <div class="submenu-flyout-title">Layanan Pegawai</div>
        <a href="{{ route('absensi-saya.index') }}"
            class="submenu-item {{ request()->routeIs('absensi-saya.*') ? 'submenu-item-active' : '' }}">Absensi Saya (GPS)</a>
        <a href="{{ route('fingerprint-saya.index') }}"
            class="submenu-item {{ request()->routeIs('fingerprint-saya.*') ? 'submenu-item-active' : '' }}">Fingerprint Saya</a>
        <a href="{{ route('tanda-tangan.index') }}"
            class="submenu-item {{ request()->routeIs('tanda-tangan.*') ? 'submenu-item-active' : '' }}">Tanda Tangan Digital</a>
        <a href="{{ route('notted.landing') }}"
            class="submenu-item {{ request()->routeIs('notted.*') ? 'submenu-item-active' : '' }}">NOTTED Social</a>
    </div>
</li>
    @endif
    @endrole
@endcan


{{-- ============================================================ --}}
{{-- ROLE: GURU KELAS --}}
{{-- ============================================================ --}}
@can('view guru kelas dashboard')
    @role('Guru Kelas')
    @if(session('active_role') == 'Guru Kelas')
        <div class="section-title">Menu Utama</div>
        <li>
            <a href="{{ route('guru-kelas.dashboard.index') }}"
                class="nav-link {{ request()->routeIs("guru-kelas.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg></div>
                <span class="nav-text">Dashboard Guru</span>
            </a>
        </li>
        {{-- GRUP: AKADEMIK & AJAR --}}
        @php
            $isUkkPenguji = \App\Models\UkkUjian::whereHas('penguji', fn($q) => $q->where('user_id', auth()->id()))->exists();
        @endphp
        <li class="submenu-dropdown"
            x-data="{ expanded: {{ request()->routeIs('guru.jadwal-saya', 'guru.lms.*', 'guru-kelas.lesson-plan.*', 'guru-kelas.teaching-module.*', 'guru-kelas.penilaian-ukk.*', 'guru-kelas.cbt-hasil.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
            @mouseenter="updateFlyoutPosition()">
            <button type="button" @click="expanded = !expanded"
                class="nav-link w-full justify-between text-left {{ request()->routeIs('guru.jadwal-saya', 'guru.lms.*', 'guru-kelas.lesson-plan.*', 'guru-kelas.teaching-module.*', 'guru-kelas.penilaian-ukk.*', 'guru-kelas.cbt-hasil.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="nav-text">Akademik & Ajar</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="expanded" x-collapse class="submenu-card">
                <a href="{{ route('guru.jadwal-saya') }}"
                    class="submenu-item {{ request()->routeIs('guru.jadwal-saya') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Jadwal Mengajar
                </a>
                @can('manage lms')
                    <a href="{{ route('guru.lms.index') }}"
                        class="submenu-item {{ request()->routeIs('guru.lms.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Ruang Belajar LMS
                    </a>
                @endcan
                <a href="{{ route('guru-kelas.lesson-plan.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.lesson-plan.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Rencana Mengajar
                </a>
                <a href="{{ route('guru-kelas.teaching-module.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.teaching-module.index', 'guru-kelas.teaching-module.create', 'guru-kelas.teaching-module.edit', 'guru-kelas.teaching-module.content.*', 'guru-kelas.teaching-module.pdf.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Modul Ajar
                </a>
                <a href="{{ route('guru-kelas.teaching-module.effective-week.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.teaching-module.effective-week.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Analisis Pekan Efektif
                </a>
                @if($isUkkPenguji)
                    <a href="{{ route('guru-kelas.penilaian-ukk.index') }}"
                        class="submenu-item {{ request()->routeIs('guru-kelas.penilaian-ukk.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Penilaian UKK
                    </a>
                @endif
                <a href="{{ route('guru-kelas.cbt-hasil.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.cbt-hasil.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Hasil Ujian CBT
                </a>
            </div>
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Akademik & Ajar</div>
                <a href="{{ route('guru.jadwal-saya') }}"
                    class="submenu-item {{ request()->routeIs('guru.jadwal-saya') ? 'submenu-item-active' : '' }}">Jadwal Mengajar</a>
                @can('manage lms')
                    <a href="{{ route('guru.lms.index') }}"
                        class="submenu-item {{ request()->routeIs('guru.lms.*') ? 'submenu-item-active' : '' }}">Ruang Belajar LMS</a>
                @endcan
                <a href="{{ route('guru-kelas.lesson-plan.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.lesson-plan.*') ? 'submenu-item-active' : '' }}">Rencana Mengajar</a>
                <a href="{{ route('guru-kelas.teaching-module.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.teaching-module.index', 'guru-kelas.teaching-module.create', 'guru-kelas.teaching-module.edit', 'guru-kelas.teaching-module.content.*', 'guru-kelas.teaching-module.pdf.*') ? 'submenu-item-active' : '' }}">Modul Ajar</a>
                <a href="{{ route('guru-kelas.teaching-module.effective-week.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.teaching-module.effective-week.*') ? 'submenu-item-active' : '' }}">Analisis Pekan Efektif</a>
                @if($isUkkPenguji)
                    <a href="{{ route('guru-kelas.penilaian-ukk.index') }}"
                        class="submenu-item {{ request()->routeIs('guru-kelas.penilaian-ukk.*') ? 'submenu-item-active' : '' }}">Penilaian UKK</a>
                @endif
                <a href="{{ route('guru-kelas.cbt-hasil.index') }}"
                    class="submenu-item {{ request()->routeIs('guru-kelas.cbt-hasil.*') ? 'submenu-item-active' : '' }}">Hasil Ujian CBT</a>
            </div>
        </li>

        {{-- GRUP: PEMBIMBING PKL --}}
        @php
            $guruPembimbingId = Auth::user()->masterGuru?->id;
            $isPembimbingPrakerin = Auth::user()->masterGuru && (
                Auth::user()->masterGuru->penempatan()->where('status', 'aktif')->exists()
                || \Illuminate\Support\Facades\DB::table('prakerin_rombels')
                    ->join('prakerin_pembimbings', 'prakerin_pembimbings.id', '=', 'prakerin_rombels.pembimbing_internal_id')
                    ->where('prakerin_rombels.status', 'aktif')
                    ->where('prakerin_pembimbings.master_guru_id', $guruPembimbingId)
                    ->exists()
            );
        @endphp
        @if ($isPembimbingPrakerin)
            <li class="submenu-dropdown"
                x-data="{ expanded: {{ request()->routeIs('pembimbing-prakerin.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
                @mouseenter="updateFlyoutPosition()">
                <button type="button" @click="expanded = !expanded"
                    class="nav-link w-full justify-between text-left {{ request()->routeIs('pembimbing-prakerin.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="flex items-center">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <span class="nav-text">Pembimbing PKL</span>
                    </div>
                    <svg :class="expanded ? 'rotate-180' : ''"
                        class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="expanded" x-collapse class="submenu-card">
                    {{-- Menu yang disembunyikan sementara (akan dikembangkan di kemudian hari) --}}
                    {{--
                    <a href="{{ route('pembimbing-prakerin.monitoring.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.monitoring.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Monitoring Prakerin
                    </a>
                    <a href="{{ route('pembimbing-prakerin.konsultasi.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.konsultasi.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Konsultasi PKL
                    </a>
                    <a href="{{ route('pembimbing-prakerin.laporan.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.laporan.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Bimbingan Laporan
                    </a>
                    --}}
                    <a href="{{ route('pembimbing-prakerin.bimbingan-laporan.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Bimbingan Lap. Prakerin
                    </a>
                </div>
                <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                    <div class="submenu-flyout-title">Pembimbing PKL</div>
                    {{-- Menu yang disembunyikan sementara (akan dikembangkan di kemudian hari) --}}
                    {{--
                    <a href="{{ route('pembimbing-prakerin.monitoring.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.monitoring.*') ? 'submenu-item-active' : '' }}">Monitoring Prakerin</a>
                    <a href="{{ route('pembimbing-prakerin.konsultasi.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.konsultasi.*') ? 'submenu-item-active' : '' }}">Konsultasi PKL</a>
                    <a href="{{ route('pembimbing-prakerin.laporan.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.laporan.*') ? 'submenu-item-active' : '' }}">Bimbingan Laporan</a>
                    --}}
                    <a href="{{ route('pembimbing-prakerin.bimbingan-laporan.index') }}"
                        class="submenu-item {{ request()->routeIs('pembimbing-prakerin.bimbingan-laporan.*') ? 'submenu-item-active' : '' }}">Bimbingan Lap. Prakerin</a>
                </div>
            </li>
        @endif

        {{-- GRUP: PERIZINAN SISWA --}}
        @canany(['manage perizinan siswa', 'manage dispensasi', 'view monitoring keterlambatan'])
            <li class="submenu-dropdown"
                x-data="{ expanded: {{ request()->routeIs('guru-kelas.persetujuan-izin-keluar.*', 'dispensasi.pengajuan.*', 'monitoring-keterlambatan.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
                @mouseenter="updateFlyoutPosition()">
                <button type="button" @click="expanded = !expanded"
                    class="nav-link w-full justify-between text-left {{ request()->routeIs('guru-kelas.persetujuan-izin-keluar.*', 'dispensasi.pengajuan.*', 'monitoring-keterlambatan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="flex items-center">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="nav-text">Izin & Disiplin Siswa</span>
                    </div>
                    <svg :class="expanded ? 'rotate-180' : ''"
                        class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="expanded" x-collapse class="submenu-card">
                    @can('manage perizinan siswa')
                        <a href="{{ route('guru-kelas.persetujuan-izin-keluar.index') }}"
                            class="submenu-item {{ (request()->routeIs('guru-kelas.persetujuan-izin-keluar.*') && !request()->routeIs('guru-kelas.persetujuan-izin-keluar.riwayat')) ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>Persetujuan Keluar
                        </a>
                        <a href="{{ route('guru-kelas.persetujuan-izin-keluar.riwayat') }}"
                            class="submenu-item {{ request()->routeIs('guru-kelas.persetujuan-izin-keluar.riwayat') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>Riwayat Persetujuan
                        </a>
                    @endcan
                    @can('manage dispensasi')
                        <a href="{{ route('dispensasi.pengajuan.index') }}"
                            class="submenu-item {{ request()->routeIs('dispensasi.pengajuan.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>Pengajuan Dispensasi
                        </a>
                    @endcan
                    @can('view monitoring keterlambatan')
                        <a href="{{ route('monitoring-keterlambatan.index') }}"
                            class="submenu-item {{ request()->routeIs('monitoring-keterlambatan.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>Monitoring Terlambat
                        </a>
                    @endcan
                </div>
                <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                    <div class="submenu-flyout-title">Izin & Disiplin Siswa</div>
                    @can('manage perizinan siswa')
                        <a href="{{ route('guru-kelas.persetujuan-izin-keluar.index') }}"
                            class="submenu-item {{ (request()->routeIs('guru-kelas.persetujuan-izin-keluar.*') && !request()->routeIs('guru-kelas.persetujuan-izin-keluar.riwayat')) ? 'submenu-item-active' : '' }}">Persetujuan Keluar</a>
                        <a href="{{ route('guru-kelas.persetujuan-izin-keluar.riwayat') }}"
                            class="submenu-item {{ request()->routeIs('guru-kelas.persetujuan-izin-keluar.riwayat') ? 'submenu-item-active' : '' }}">Riwayat Persetujuan</a>
                    @endcan
                    @can('manage dispensasi')
                        <a href="{{ route('dispensasi.pengajuan.index') }}"
                            class="submenu-item {{ request()->routeIs('dispensasi.pengajuan.*') ? 'submenu-item-active' : '' }}">Pengajuan Dispensasi</a>
                    @endcan
                    @can('view monitoring keterlambatan')
                        <a href="{{ route('monitoring-keterlambatan.index') }}"
                            class="submenu-item {{ request()->routeIs('monitoring-keterlambatan.*') ? 'submenu-item-active' : '' }}">Monitoring Terlambat</a>
                    @endcan
                </div>
            </li>
        @endcanany

        {{-- GRUP: LAYANAN PEGAWAI --}}
        <li class="submenu-dropdown"
            x-data="{ expanded: {{ request()->routeIs('absensi-saya.*', 'fingerprint-saya.*', 'guru.izin.*', 'guru.dapodik.*', 'tanda-tangan.*', 'notted.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition() { const r = this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop = r.top; } }"
            @mouseenter="updateFlyoutPosition()">
            <button type="button" @click="expanded = !expanded"
                class="nav-link w-full justify-between text-left {{ request()->routeIs('absensi-saya.*', 'fingerprint-saya.*', 'guru.izin.*', 'guru.dapodik.*', 'tanda-tangan.*', 'notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="nav-text">Layanan Pegawai</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div x-show="expanded" x-collapse class="submenu-card">
                <a href="{{ route('absensi-saya.index') }}"
                    class="submenu-item {{ request()->routeIs('absensi-saya.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Absensi Saya (GPS)
                </a>
                <a href="{{ route('fingerprint-saya.index') }}"
                    class="submenu-item {{ request()->routeIs('fingerprint-saya.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Fingerprint Saya
                </a>
                <a href="{{ route('guru.izin.index') }}"
                    class="submenu-item {{ request()->routeIs('guru.izin.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Pengajuan Izin Guru
                </a>
                @if(auth()->check() && (auth()->user()->isSpmbPiketOfficer() || auth()->user()->hasRole('Super Admin')))
                    <a href="{{ route('guru.spmb-piket.absensi.index') }}"
                        class="submenu-item {{ request()->routeIs('guru.spmb-piket.absensi.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>Absensi Piket SPMB
                    </a>
                @endif
                <a href="{{ route('guru.dapodik.index') }}"
                    class="submenu-item {{ request()->routeIs('guru.dapodik.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Data Dapodik Saya
                </a>
                <a href="{{ route('tanda-tangan.index') }}"
                    class="submenu-item {{ request()->routeIs('tanda-tangan.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>Tanda Tangan Digital
                </a>
                <a href="{{ route('notted.landing') }}"
                    class="submenu-item {{ request()->routeIs('notted.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>NOTTED Social
                </a>
            </div>
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Layanan Pegawai</div>
                <a href="{{ route('absensi-saya.index') }}"
                    class="submenu-item {{ request()->routeIs('absensi-saya.*') ? 'submenu-item-active' : '' }}">Absensi Saya (GPS)</a>
                <a href="{{ route('fingerprint-saya.index') }}"
                    class="submenu-item {{ request()->routeIs('fingerprint-saya.*') ? 'submenu-item-active' : '' }}">Fingerprint Saya</a>
                <a href="{{ route('guru.izin.index') }}"
                    class="submenu-item {{ request()->routeIs('guru.izin.*') ? 'submenu-item-active' : '' }}">Pengajuan Izin Guru</a>
                @if(auth()->check() && (auth()->user()->isSpmbPiketOfficer() || auth()->user()->hasRole('Super Admin')))
                    <a href="{{ route('guru.spmb-piket.absensi.index') }}"
                        class="submenu-item {{ request()->routeIs('guru.spmb-piket.absensi.*') ? 'submenu-item-active' : '' }}">Absensi Piket SPMB</a>
                @endif
                <a href="{{ route('guru.dapodik.index') }}"
                    class="submenu-item {{ request()->routeIs('guru.dapodik.*') ? 'submenu-item-active' : '' }}">Data Dapodik Saya</a>
                <a href="{{ route('tanda-tangan.index') }}"
                    class="submenu-item {{ request()->routeIs('tanda-tangan.*') ? 'submenu-item-active' : '' }}">Tanda Tangan Digital</a>
                <a href="{{ route('notted.landing') }}"
                    class="submenu-item {{ request()->routeIs('notted.*') ? 'submenu-item-active' : '' }}">NOTTED Social</a>
            </div>
        </li>
    @endif
    @endrole
@endcan


{{-- ============================================================ --}}
{{-- ROLE: WAKA KESISWAAN --}}
{{-- ============================================================ --}}
@role('Waka Kesiswaan')
@if(session('active_role') == 'Waka Kesiswaan')
    <div class="section-title">Sosial Media</div>
    <li>
        <a href="{{ route('notted.landing') }}"
            class="nav-link {{ request()->routeIs('notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <span class="nav-text">NOTTED Social</span>
        </a>
    </li>
    @can('view kesiswaan dashboard')
        <li>
            <a href="{{ route('kesiswaan.dashboard.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg></div>
                <span class="nav-text">Dashboard Kesiswaan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('buku-induk.index') }}"
                class="nav-link {{ request()->routeIs('buku-induk.*', 'wali-kelas.buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                    </svg></div>
                <span class="nav-text">Buku Induk Siswa</span>
            </a>
        </li>
        @include('shared.fingerprint-saya-nav-link')
    @endcan

    <li class="submenu-dropdown"
        x-data="{ 
            expanded: {{ request()->routeIs('kesiswaan.ujian-semester.*') || request()->routeIs('kesiswaan.leger-nilai.*') ? 'true' : 'false' }},
            flyoutTop: 0,
            updateFlyoutPosition() {
                const rect = this.$el.querySelector('button').getBoundingClientRect();
                this.flyoutTop = rect.top;
            }
        }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('kesiswaan.ujian-semester.*') || request()->routeIs('kesiswaan.leger-nilai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-6h13M9 5h13M5 5h.01M5 11h.01M5 17h.01" />
                    </svg>
                </div>
                <span class="nav-text">Nilai Ujian Semester</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''"
                class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('kesiswaan.ujian-semester.index') }}"
                class="submenu-item {{ request()->routeIs('kesiswaan.ujian-semester.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Kelola Nilai
            </a>
            <a href="{{ route('kesiswaan.leger-nilai.index') }}"
                class="submenu-item {{ request()->routeIs('kesiswaan.leger-nilai.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Leger Nilai
            </a>
        </div>

        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Nilai Ujian Semester</div>
            <a href="{{ route('kesiswaan.ujian-semester.index') }}"
                class="submenu-item {{ request()->routeIs('kesiswaan.ujian-semester.*') ? 'submenu-item-active' : '' }}">
                Kelola Nilai
            </a>
            <a href="{{ route('kesiswaan.leger-nilai.index') }}"
                class="submenu-item {{ request()->routeIs('kesiswaan.leger-nilai.*') ? 'submenu-item-active' : '' }}">
                Leger Nilai
            </a>
        </div>
    </li>

    {{-- Dropdown Master Data (Hybrid: Inline + Flyout) --}}
    @canany(['manage kelas', 'manage siswa', 'manage rombel'])
        <li class="submenu-dropdown"
            x-data="{ 
                                                                                                                                                expanded: {{ request()->routeIs(['master-data.kelas.*', 'master-data.siswa.*', 'master-data.rombel.*', 'master-data.alumni.*', 'master-data.student-registration.*']) ? 'true' : 'false' }},
                                                                                                                                                flyoutTop: 0,
                                                                                                                                                updateFlyoutPosition() {
                                                                                                                                                    const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                                    this.flyoutTop = rect.top;
                                                                                                                                                }
                                                                                                                                            }"
            @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs(['master-data.kelas.*', 'master-data.siswa.*', 'master-data.rombel.*', 'master-data.alumni.*', 'master-data.student-registration.*']) ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="nav-text">Master Data</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Inline Card Submenu (Expanded Sidebar) -->
            <div x-show="expanded" x-collapse class="submenu-card">
                @can('manage kelas')
                    <a href="{{ route('master-data.kelas.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.kelas.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Data Kelas
                    </a>
                @endcan
                @can('manage siswa')
                    <a href="{{ route('master-data.siswa.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.siswa.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Data Siswa
                    </a>
                @endcan
                <a href="{{ route('master-data.student-registration.index') }}"
                    class="submenu-item {{ request()->routeIs('master-data.student-registration.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Registrasi Siswa Baru
                </a>
                @can('manage rombel')
                    <a href="{{ route('master-data.rombel.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.rombel.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Data Rombel
                    </a>
                @endcan
                <a href="{{ route('master-data.alumni.index') }}"
                    class="submenu-item {{ request()->routeIs('master-data.alumni.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Data Alumni
                </a>
            </div>

            <!-- Flyout Submenu (Collapsed Sidebar) -->
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Master Data</div>
                @can('manage kelas')
                    <a href="{{ route('master-data.kelas.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.kelas.*') ? 'submenu-item-active' : '' }}">
                        Data Kelas
                    </a>
                @endcan
                @can('manage siswa')
                    <a href="{{ route('master-data.siswa.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.siswa.*') ? 'submenu-item-active' : '' }}">
                        Data Siswa
                    </a>
                @endcan
                <a href="{{ route('master-data.student-registration.index') }}"
                    class="submenu-item {{ request()->routeIs('master-data.student-registration.*') ? 'submenu-item-active' : '' }}">
                    Registrasi Siswa Baru
                </a>
                @can('manage rombel')
                    <a href="{{ route('master-data.rombel.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.rombel.*') ? 'submenu-item-active' : '' }}">
                        Data Rombel
                    </a>
                @endcan
                <a href="{{ route('master-data.alumni.index') }}"
                    class="submenu-item {{ request()->routeIs('master-data.alumni.*') ? 'submenu-item-active' : '' }}">
                    Data Alumni
                </a>
            </div>
        </li>
    @endcanany

    @can('monitoring izin')
        <li>
            <a href="{{ route('kesiswaan.monitoring-izin.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.monitoring-izin.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg></div>
                <span class="nav-text">Monitoring Izin</span>
            </a>
        </li>
    @endcan

    @can('manage penanganan terlambat')
        @can('view monitoring keterlambatan')
            <li>
                <a href="{{ route('monitoring-keterlambatan.index') }}"
                    class="nav-link {{ request()->routeIs("monitoring-keterlambatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Monitoring Terlambat</span>
                </a>
            </li>
            <li>
                <a href="{{ route('kesiswaan.analisa-keterlambatan.index') }}"
                    class="nav-link {{ request()->routeIs("kesiswaan.analisa-keterlambatan.index") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg></div>
                    <span class="nav-text">Analisa Keterlambatan</span>
                </a>
            </li>
        @endcan
        @can('view coaching analytics')
            <li>
                <a href="{{ route('coaching-analytics.index') }}"
                    class="nav-link {{ request()->routeIs("coaching-analytics.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg></div>
                    <span class="nav-text">Analisa Coaching</span>
                    <span
                        class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">NEW</span>
                </a>
            </li>
        @endcan
    @endcan

    @can('monitoring izin')
        <li>
            <a href="{{ route('kesiswaan.riwayat-izin-keluar.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.riwayat-izin-keluar.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg></div>
                <span class="nav-text">History Izin Keluar</span>
            </a>
        </li>
    @endcan

    @can('manage dispensasi')
        <li>
            <a href="{{ route('kesiswaan.persetujuan-dispensasi.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.persetujuan-dispensasi.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg></div>
                <span class="nav-text">Persetujuan Dispensasi</span>
            </a>
        </li>
    @endcan

    @can('manage panggilan ortu')
        <li>
            <a href="{{ route('kesiswaan.pengaduan.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.pengaduan.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                    </svg></div>
                <span class="nav-text">Pengaduan Orang Tua</span>
            </a>
        </li>
    @endcan

    @can('manage kartu akses')
        <li>
            <a href="{{ route('kesiswaan.kartu-akses.index') }}"
                class="nav-link {{ request()->routeIs("kesiswaan.kartu-akses.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg></div>
                <span class="nav-text">Stella Access Card</span>
                <span
                    class="nav-badge bg-indigo-100 text-indigo-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">NEW</span>
            </a>
        </li>
    @endcan

    {{-- Dropdown Poin & Tata Tertib --}}
    @canany(['manage poin pelanggaran', 'manage poin prestasi', 'manage pemutihan poin'])
        <li class="submenu-dropdown"
            x-data="{ 
                                                                                                                                                expanded: {{ request()->routeIs('kesiswaan.poin-peraturan.*') || request()->routeIs('kesiswaan.input-*') ? 'true' : 'false' }},
                                                                                                                                                flyoutTop: 0,
                                                                                                                                                updateFlyoutPosition() {
                                                                                                                                                    const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                                    this.flyoutTop = rect.top;
                                                                                                                                                }
                                                                                                                                            }"
            @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs('kesiswaan.poin-peraturan.*') || request()->routeIs('kesiswaan.input-*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="nav-text">Poin & Tata Tertib</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Inline Card Submenu -->
            <div x-show="expanded" x-collapse class="submenu-card">
                @can('manage poin pelanggaran')
                    <a href="{{ route('kesiswaan.poin-peraturan.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.poin-peraturan.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Manajemen Aturan
                    </a>
                    <a href="{{ route('kesiswaan.input-pelanggaran.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-pelanggaran.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Input Pelanggaran
                    </a>
                @endcan
                @can('manage poin prestasi')
                    <a href="{{ route('kesiswaan.input-prestasi.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-prestasi.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Input Prestasi
                    </a>
                @endcan
                @can('manage pemutihan poin')
                    <a href="{{ route('kesiswaan.input-pemutihan.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-pemutihan.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Pemutihan Poin
                    </a>
                @endcan
            </div>

            <!-- Flyout Submenu -->
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Poin & Tata Tertib</div>
                @can('manage poin pelanggaran')
                    <a href="{{ route('kesiswaan.poin-peraturan.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.poin-peraturan.*') ? 'submenu-item-active' : '' }}">
                        Manajemen Aturan
                    </a>
                    <a href="{{ route('kesiswaan.input-pelanggaran.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-pelanggaran.*') ? 'submenu-item-active' : '' }}">
                        Input Pelanggaran
                    </a>
                @endcan
                @can('manage poin prestasi')
                    <a href="{{ route('kesiswaan.input-prestasi.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-prestasi.*') ? 'submenu-item-active' : '' }}">
                        Input Prestasi
                    </a>
                @endcan
                @can('manage pemutihan poin')
                    <a href="{{ route('kesiswaan.input-pemutihan.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.input-pemutihan.*') ? 'submenu-item-active' : '' }}">
                        Pemutihan Poin
                    </a>
                @endcan
            </div>
        </li>
    @endcanany

    {{-- Dropdown Monitoring BK --}}
    @canany(['manage pembinaan rutin', 'manage jadwal konsultasi', 'manage panggilan ortu'])
        <li class="submenu-dropdown"
            x-data="{ 
                                                                                                                                                expanded: {{ request()->routeIs('kesiswaan.monitoring-bk.*') || request()->routeIs('kesiswaan.panggilan-ortu.*') ? 'true' : 'false' }},
                                                                                                                                                flyoutTop: 0,
                                                                                                                                                updateFlyoutPosition() {
                                                                                                                                                    const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                                    this.flyoutTop = rect.top;
                                                                                                                                                }
                                                                                                                                            }"
            @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs('kesiswaan.monitoring-bk.*') || request()->routeIs('kesiswaan.panggilan-ortu.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <span class="nav-text">Monitoring BK</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Inline Card Submenu -->
            <div x-show="expanded" x-collapse class="submenu-card">
                @can('manage pembinaan rutin')
                    <a href="{{ route('kesiswaan.monitoring-bk.pembinaan') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.monitoring-bk.pembinaan') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Pembinaan Rutin
                    </a>
                @endcan
                @can('manage jadwal konsultasi')
                    <a href="{{ route('kesiswaan.monitoring-bk.konsultasi') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.monitoring-bk.konsultasi') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Konsultasi Siswa
                    </a>
                @endcan
                @can('manage panggilan ortu')
                    <a href="{{ route('kesiswaan.panggilan-ortu.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.panggilan-ortu.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Panggilan Orang Tua
                    </a>
                @endcan
            </div>

            <!-- Flyout Submenu -->
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Monitoring BK</div>
                @can('manage pembinaan rutin')
                    <a href="{{ route('kesiswaan.monitoring-bk.pembinaan') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.monitoring-bk.pembinaan') ? 'submenu-item-active' : '' }}">
                        Pembinaan Rutin
                    </a>
                @endcan
                @can('manage jadwal konsultasi')
                    <a href="{{ route('kesiswaan.monitoring-bk.konsultasi') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.monitoring-bk.konsultasi') ? 'submenu-item-active' : '' }}">
                        Konsultasi Siswa
                    </a>
                @endcan
                @can('manage panggilan ortu')
                    <a href="{{ route('kesiswaan.panggilan-ortu.index') }}"
                        class="submenu-item {{ request()->routeIs('kesiswaan.panggilan-ortu.*') ? 'submenu-item-active' : '' }}">
                        Panggilan Orang Tua
                    </a>
                @endcan
            </div>
        </li>
    @endcanany

    <li>
        <a href="{{ route('tanda-tangan.index') }}"
            class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <span class="nav-text">Tanda Tangan Digital</span>
        </a>
    </li>

    <div class="section-title">Layanan Digital &amp; Display</div>
    <li>
        <a href="{{ route('smart-tv.index') }}"
            class="nav-link {{ request()->routeIs('smart-tv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="nav-text">Display Smart TV &amp; Mading</span>
        </a>
    </li>

@endif
@endrole

{{-- ============================================================ --}}
{{-- ROLE: KURIKULUM --}}
{{-- ============================================================ --}}
@canany(['manage jam pelajaran', 'manage mata pelajaran', 'manage guru', 'manage jadwal pelajaran', 'manage distribusi mapel'])
    @role('Kurikulum')
    @if(session('active_role') == 'Kurikulum')
        <div class="section-title">Sosial Media</div>
            <li>
                <a href="{{ route('notted.landing') }}"
                    class="nav-link {{ request()->routeIs('notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="nav-text">NOTTED Social</span>
                </a>
            </li>
                <li>
                    <a href="{{ route('kurikulum.dashboard.index') }}"
                        class="nav-link {{ request()->routeIs("kurikulum.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg></div>
                        <span class="nav-text">Dashboard Kurikulum</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('kurikulum.leger-buku-induk.index') }}"
                        class="nav-link {{ request()->routeIs('kurikulum.leger-buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg></div>
                        <span class="nav-text">Leger Nilai Buku Induk</span>
                    </a>
                </li>
                @include('shared.fingerprint-saya-nav-link')

                <li class="submenu-dropdown" x-data="{ 
                                                                                                                                        expanded: {{ request()->routeIs('kurikulum.jam-pelajaran.*') || request()->routeIs('kurikulum.mata-pelajaran.*') || request()->routeIs('kurikulum.master-guru.*') || request()->routeIs('kurikulum.jadwal-pelajaran.*') ? 'true' : 'false' }},
                                                                                                                                        flyoutTop: 0,
                                                                                                                                        updateFlyoutPosition() {
                                                                                                                                            const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                            this.flyoutTop = rect.top;
                                                                                                                                        }
                                                                                                                                    }"
                    @mouseenter="updateFlyoutPosition()">
                    <button @click="expanded = !expanded"
                        class="nav-link w-full {{ request()->routeIs('kurikulum.jam-pelajaran.*') || request()->routeIs('kurikulum.mata-pelajaran.*') || request()->routeIs('kurikulum.master-guru.*') || request()->routeIs('kurikulum.jadwal-pelajaran.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="flex items-center">
                            <div class="nav-icon-container">
                                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <span class="nav-text">Data Kurikulum</span>
                        </div>
                        <svg :class="expanded ? 'rotate-180' : ''"
                            class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Inline Card Submenu -->
                    <div x-show="expanded" x-collapse class="submenu-card">
                        @can('manage jam pelajaran')
                            <a href="{{ route('kurikulum.jam-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.jam-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Pengaturan Jam
                            </a>
                        @endcan
                        @can('manage mata pelajaran')
                            <a href="{{ route('kurikulum.mata-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.mata-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Mata Pelajaran
                            </a>
                        @endcan
                        @can('manage guru')
                            <a href="{{ route('kurikulum.master-guru.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.master-guru.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Data Guru
                            </a>
                        @endcan
                        @can('manage jadwal pelajaran')
                            <a href="{{ route('kurikulum.jadwal-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.jadwal-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Jadwal Pelajaran
                            </a>
                        @endcan
                        @can('manage distribusi mapel')
                            <a href="{{ route('kurikulum.distribusi-mapel.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.distribusi-mapel.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Distribusi Mapel
                            </a>
                        @endcan
                    </div>

                    <!-- Flyout Submenu -->
                    <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                        <div class="submenu-flyout-title">Data Kurikulum</div>
                        @can('manage jam pelajaran')
                            <a href="{{ route('kurikulum.jam-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.jam-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                Pengaturan Jam
                            </a>
                        @endcan
                        @can('manage mata pelajaran')
                            <a href="{{ route('kurikulum.mata-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.mata-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                Mata Pelajaran
                            </a>
                        @endcan
                        @can('manage guru')
                            <a href="{{ route('kurikulum.master-guru.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.master-guru.*') ? 'submenu-item-active' : '' }}">
                                Data Guru
                            </a>
                        @endcan
                        @can('manage jadwal pelajaran')
                            <a href="{{ route('kurikulum.jadwal-pelajaran.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.jadwal-pelajaran.*') ? 'submenu-item-active' : '' }}">
                                Jadwal Pelajaran
                            </a>
                        @endcan
                        @can('manage distribusi mapel')
                            <a href="{{ route('kurikulum.distribusi-mapel.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.distribusi-mapel.*') ? 'submenu-item-active' : '' }}">
                                Distribusi Mapel
                            </a>
                        @endcan
                    </div>
                </li>

                <li class="submenu-dropdown" x-data="{ 
                                                                                                                                        expanded: {{ request()->routeIs('kurikulum.monitoring-absensi-guru.*') || request()->routeIs('kurikulum.monitoring-absensi-per-kelas.*') || request()->routeIs('kurikulum.analisa-semester.*') || request()->routeIs('kurikulum.persetujuan-izin-guru.*') ? 'true' : 'false' }},
                                                                                                                                        flyoutTop: 0,
                                                                                                                                        updateFlyoutPosition() {
                                                                                                                                            const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                            this.flyoutTop = rect.top;
                                                                                                                                        }
                                                                                                                                    }"
                    @mouseenter="updateFlyoutPosition()">
                    <button @click="expanded = !expanded"
                        class="nav-link w-full {{ request()->routeIs('kurikulum.monitoring-absensi-guru.*') || request()->routeIs('kurikulum.monitoring-absensi-per-kelas.*') || request()->routeIs('kurikulum.analisa-semester.*') || request()->routeIs('kurikulum.persetujuan-izin-guru.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="flex items-center">
                            <div class="nav-icon-container">
                                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <span class="nav-text">Absensi Guru</span>
                        </div>
                        <svg :class="expanded ? 'rotate-180' : ''"
                            class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Inline Card Submenu -->
                    <div x-show="expanded" x-collapse class="submenu-card">
                        @can('manage monitoring absensi guru')
                            <a href="{{ route('kurikulum.monitoring-absensi-guru.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.monitoring-absensi-guru.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Monitoring Harian
                            </a>
                            <a href="{{ route('kurikulum.monitoring-absensi-per-kelas.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.monitoring-absensi-per-kelas.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Monitoring Per Kelas
                            </a>
                        @endcan
                        @can('view analisa kurikulum')
                            <a href="{{ route('kurikulum.analisa-semester.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.analisa-semester.*') ? 'submenu-item-active' : '' }}">
                                <span class="submenu-dot"></span>
                                Analisa Semester
                            </a>
                        @endcan
                        <a href="{{ route('kurikulum.persetujuan-izin-guru.index') }}"
                            class="submenu-item {{ request()->routeIs('kurikulum.persetujuan-izin-guru.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>
                            Persetujuan Izin Guru
                        </a>
                    </div>

                    <!-- Flyout Submenu -->
                    <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                        <div class="submenu-flyout-title">Absensi Guru</div>
                        @can('manage monitoring absensi guru')
                            <a href="{{ route('kurikulum.monitoring-absensi-guru.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.monitoring-absensi-guru.*') ? 'submenu-item-active' : '' }}">
                                Monitoring Harian
                            </a>
                            <a href="{{ route('kurikulum.monitoring-absensi-per-kelas.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.monitoring-absensi-per-kelas.*') ? 'submenu-item-active' : '' }}">
                                Monitoring Per Kelas
                            </a>
                        @endcan
                        @can('view analisa kurikulum')
                            <a href="{{ route('kurikulum.analisa-semester.index') }}"
                                class="submenu-item {{ request()->routeIs('kurikulum.analisa-semester.*') ? 'submenu-item-active' : '' }}">
                                Analisa Semester
                            </a>
                        @endcan
                        <a href="{{ route('kurikulum.persetujuan-izin-guru.index') }}"
                            class="submenu-item {{ request()->routeIs('kurikulum.persetujuan-izin-guru.*') ? 'submenu-item-active' : '' }}">
                            Persetujuan Izin Guru
                        </a>
                    </div>
                </li>

                {{-- UKK --}}
                <div class="section-title">UKK</div>
                <li>
                    <a href="{{ route('kurikulum.ukk.rekap-nilai.index') }}"
                        class="nav-link {{ request()->routeIs('kurikulum.ukk.rekap-nilai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                        <span class="nav-text">Rekap Nilai UKK</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('kurikulum.ukk.monitoring-penguji.index') }}"
                        class="nav-link {{ request()->routeIs('kurikulum.ukk.monitoring-penguji.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <span class="nav-text">Monitoring Penguji UKK</span>
                    </a>
                </li>

                {{-- Menu Tanda Tangan Digital --}}
                <li>
                    <a href="{{ route('tanda-tangan.index') }}"
                        class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="nav-text">Tanda Tangan Digital</span>
                    </a>
                </li>

                {{-- Menu Pengumuman Kelulusan --}}
                <li>
                    <a href="{{ route('kurikulum.pengumuman-kelulusan.index') }}"
                        class="nav-link {{ request()->routeIs('kurikulum.pengumuman-kelulusan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <span class="nav-text">Pengumuman Kelulusan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('monitoring.bimbingan-laporan.index') }}" title="Monitoring Bimbingan Laporan Prakerin"
                        class="nav-link {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414A1 1 0 0117 7.414V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span class="nav-text">Monitoring Bimbingan PKL</span>
                        <span class="nav-badge bg-rose-100 text-rose-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
                    </a>
                </li>

                <div class="section-title">Ujian CBT</div>
                <li>
                    <a href="{{ route('kurikulum.cbt-hasil.index') }}"
                        class="nav-link {{ request()->routeIs('kurikulum.cbt-hasil.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                        <span class="nav-text">Tarik Hasil Ujian CBT</span>
                    </a>
                </li>

                <div class="section-title">Layanan Digital &amp; Display</div>
                <li>
                    <a href="{{ route('smart-tv.index') }}"
                        class="nav-link {{ request()->routeIs('smart-tv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="nav-text">Display Smart TV &amp; Mading</span>
                    </a>
                </li>
    @endif
        @endrole
@endcanany

{{-- ============================================================ --}}
{{-- ROLE: GURU BK --}}
{{-- ============================================================ --}}
@can('view bk dashboard')
@role('Guru BK')
@if(session('active_role') == 'Guru BK')
<div class="section-title">Sosial Media</div>
<li>
    <a href="{{ route('notted.landing') }}"
        class="nav-link {{ request()->routeIs('notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <span class="nav-text">NOTTED Social</span>
    </a>
</li>
<li>
    <a href="{{ route('bk.dashboard.index') }}"
        class="nav-link {{ request()->routeIs("bk.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg></div>
        <span class="nav-text">Dashboard BK</span>
    </a>
</li>
<li>
    <a href="{{ route('buku-induk.index') }}"
        class="nav-link {{ request()->routeIs('buku-induk.*', 'wali-kelas.buku-induk.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
            </svg></div>
        <span class="nav-text">Buku Induk Siswa</span>
    </a>
</li>
@include('shared.fingerprint-saya-nav-link')
@can('monitoring izin')
    <li>
        <a href="{{ route('bk.monitoring.index') }}"
            class="nav-link {{ request()->routeIs("bk.monitoring.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg></div>
            <span class="nav-text">Monitoring Izin</span>
        </a>
    </li>
@endcan
@can('view monitoring keterlambatan')
    <li>
        <a href="{{ route('monitoring-keterlambatan.index') }}"
            class="nav-link {{ request()->routeIs("monitoring-keterlambatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg></div>
            <span class="nav-text">Monitoring Terlambat</span>
        </a>
    </li>
@endcan
@can('view coaching analytics')
    <li>
        <a href="{{ route('coaching-analytics.index') }}"
            class="nav-link {{ request()->routeIs("coaching-analytics.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg></div>
            <span class="nav-text">Analisa Coaching</span>
        </a>
    </li>
@endcan
@can('manage poin pelanggaran')
    <li>
        <a href="{{ route('bk.monitoring-catatan.index') }}"
            class="nav-link {{ request()->routeIs("bk.monitoring-catatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg></div>
            <span class="nav-text">Monitoring Catatan</span>
        </a>
    </li>
@endcan
<li>
    <a href="{{ route('kesiswaan.pengaduan.index') }}"
        class="nav-link {{ request()->routeIs("kesiswaan.pengaduan.*") ? "nav-link-active" : "nav-link-inactive" }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
            </svg></div>
        <span class="nav-text">Pengaduan Orang Tua</span>
    </a>
</li>

@canany(['manage poin pelanggaran', 'manage poin prestasi', 'manage pemutihan poin'])
<li class="submenu-dropdown" x-data="{ 
        expanded: {{ request()->routeIs('kesiswaan.input-pelanggaran.*') || request()->routeIs('kesiswaan.input-prestasi.*') || request()->routeIs('kesiswaan.input-pemutihan.*') ? 'true' : 'false' }},
        flyoutTop: 0,
        updateFlyoutPosition() {
            const rect = this.$el.querySelector('button').getBoundingClientRect();
            this.flyoutTop = rect.top;
        }
    }" @mouseenter="updateFlyoutPosition()">
    <button @click="expanded = !expanded"
        class="nav-link w-full {{ request()->routeIs('kesiswaan.input-pelanggaran.*') || request()->routeIs('kesiswaan.input-prestasi.*') || request()->routeIs('kesiswaan.input-pemutihan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="flex items-center">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Poin & Tata Tertib</span>
        </div>
        <svg :class="expanded ? 'rotate-180' : ''"
            class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Inline Card Submenu -->
    <div x-show="expanded" x-collapse class="submenu-card">
        <a href="{{ route('kesiswaan.input-pelanggaran.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-pelanggaran.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>
            Input Pelanggaran
        </a>
        <a href="{{ route('kesiswaan.input-prestasi.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-prestasi.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>
            Input Prestasi
        </a>
        <a href="{{ route('kesiswaan.input-pemutihan.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-pemutihan.*') ? 'submenu-item-active' : '' }}">
            <span class="submenu-dot"></span>
            Pemutihan Poin
        </a>
    </div>

    <!-- Flyout Submenu -->
    <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
        <div class="submenu-flyout-title">Poin & Tata Tertib</div>
        <a href="{{ route('kesiswaan.input-pelanggaran.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-pelanggaran.*') ? 'submenu-item-active' : '' }}">
            Input Pelanggaran
        </a>
        <a href="{{ route('kesiswaan.input-prestasi.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-prestasi.*') ? 'submenu-item-active' : '' }}">
            Input Prestasi
        </a>
        <a href="{{ route('kesiswaan.input-pemutihan.index') }}"
            class="submenu-item {{ request()->routeIs('kesiswaan.input-pemutihan.*') ? 'submenu-item-active' : '' }}">
            Pemutihan Poin
        </a>
    </div>
</li>
@endcan

<div class="section-title">Layanan BK</div>
@can('manage jadwal konsultasi')
    <li>
        <a href="{{ route('bk.konsultasi.index') }}"
            class="nav-link {{ request()->routeIs("bk.konsultasi.*") ? "nav-link-active" : "nav-link-inactive" }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg></div>
            <span class="nav-text">Konsultasi Siswa</span>
        </a>
    </li>
@endcan
@can('view chat bk')
    <li>
        <a href="{{ route('bk.chat.index') }}"
            class="flex items-center justify-between px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('bk.chat.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg></div>
                <span class="nav-text">Chat Konsultasi</span>
            </div>
            <template x-if="unreadChatCount > 0">
                <span class="nav-badge bg-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full"
                    x-text="unreadChatCount"></span>
            </template>
        </a>
    </li>
@endcan

    <div class="section-title">Layanan Digital &amp; Display</div>
    <li>
        <a href="{{ route('smart-tv.index') }}"
            class="nav-link {{ request()->routeIs('smart-tv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="nav-text">Display Smart TV &amp; Mading</span>
        </a>
    </li>
@endif
@endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: GURU PIKET --}}
{{-- ============================================================ --}}
@can('view piket dashboard')
    @role('Guru Piket')
    @if(session('active_role') == 'Guru Piket')
        <div class="section-title">Sosial Media</div>
        <li>
            <a href="{{ route('notted.landing') }}"
                class="nav-link {{ request()->routeIs('notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <span class="nav-text">NOTTED Social</span>
            </a>
        </li>
            <li>
                <a href="{{ route('piket.dashboard.index') }}"
                    class="nav-link {{ request()->routeIs("piket.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg></div>
                    <span class="nav-text">Dashboard Piket</span>
                </a>
            </li>
            @include('shared.fingerprint-saya-nav-link')
            @can('manage penanganan terlambat')
                <li>
                    <a href="{{ route('piket.verifikasi-terlambat.index') }}"
                        class="nav-link {{ request()->routeIs("piket.verifikasi-terlambat.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg></div>
                        <span class="nav-text">Verifikasi Terlambat</span>
                    </a>
                </li>
            @endcan
            @can('manage penanganan terlambat')
                <li>
                    <a href="{{ route('piket.penanganan-terlambat.index') }}"
                        class="nav-link {{ request()->routeIs("piket.penanganan-terlambat.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg></div>
                        <span class="nav-text">Penanganan Terlambat</span>
                    </a>
                </li>
            @endcan
            <li>
                <a href="{{ route('piket.monitoring.index') }}"
                    class="nav-link {{ request()->routeIs("piket.monitoring.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg></div>
                    <span class="nav-text">Monitoring Izin</span>
                </a>
            </li>
            @can('view monitoring keterlambatan')
                <li>
                    <a href="{{ route('monitoring-keterlambatan.index') }}"
                        class="nav-link {{ request()->routeIs("monitoring-keterlambatan.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg></div>
                        <span class="nav-text">Monitoring Terlambat</span>
                    </a>
                </li>
            @endcan
            <li>
                <a href="{{ route('piket.persetujuan-izin-keluar.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ (request()->routeIs('piket.persetujuan-izin-keluar.*') && !request()->routeIs('piket.persetujuan-izin-keluar.riwayat')) ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Persetujuan Keluar</span>
                </a>
            </li>
            <li>
                <a href="{{ route('piket.persetujuan-izin-keluar.riwayat') }}"
                    class="nav-link {{ request()->routeIs("piket.persetujuan-izin-keluar.riwayat") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Riwayat Keluar</span>
                </a>
            </li>
            @can('manage absensi guru')
                <li>
                    <a href="{{ route('piket.absensi-guru.index') }}"
                        class="nav-link {{ request()->routeIs("piket.absensi-guru.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg></div>
                        <span class="nav-text">Absensi Guru</span>
                    </a>
                </li>
            @endcan
            @can('monitoring izin')
                <li>
                    <a href="{{ route('piket.persetujuan-izin-guru.index') }}"
                        class="nav-link {{ request()->routeIs("piket.persetujuan-izin-guru.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg></div>
                        <span class="nav-text">Persetujuan Izin Guru</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('piket.monitoring-izin-guru.index') }}"
                        class="nav-link {{ request()->routeIs("piket.monitoring-izin-guru.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg></div>
                        <span class="nav-text">Monitoring Izin Guru</span>
                    </a>
                </li>
            @endcan
            <div class="section-title">Layanan Digital</div>
            <li>
                <a href="{{ route('smart-tv.index') }}"
                    class="nav-link {{ request()->routeIs('smart-tv.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="nav-text">Display Smart TV &amp; Mading</span>
                </a>
            </li>
            <li>
                <a href="{{ route('tanda-tangan.index') }}"
                    class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="nav-text">Tanda Tangan Digital</span>
                </a>
            </li>
            <div class="section-title">Pusat Bantuan</div>
            <li>
                <a href="{{ route('docs.piket') }}" target="_blank"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors nav-link-inactive">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg></div>
                    <span class="nav-text">Panduan Penggunaan</span>
                </a>
            </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: SECURITY --}}
{{-- ============================================================ --}}
@can('manage gate terminal')
    @role('Security')
    @if(session('active_role') == 'Security')
        <div class="section-title">Sosial Media</div>
        <li>
            <a href="{{ route('notted.landing') }}"
                class="nav-link {{ request()->routeIs('notted.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <span class="nav-text">NOTTED Social</span>
            </a>
        </li>
            <li>
                <a href="{{ route('security.dashboard.index') }}"
                    class="nav-link {{ request()->routeIs("security.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                        </svg></div>
                    <span class="nav-text">Dashboard Security</span>
                </a>
            </li>
            @include('shared.fingerprint-saya-nav-link')
            <li>
                <a href="{{ route('security.pendataan-terlambat.index') }}"
                    class="nav-link {{ request()->routeIs("security.pendataan-terlambat.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Pendataan Terlambat</span>
                </a>
            </li>
            <li>
                <a href="{{ route('security.verifikasi.riwayat') }}"
                    class="nav-link {{ request()->routeIs("security.verifikasi.riwayat") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Riwayat Izin</span>
                </a>
            </li>
            <li>
                <a href="{{ route('security.verifikasi.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg transition-colors {{ (request()->routeIs('security.verifikasi.*') && !request()->routeIs('security.verifikasi.riwayat') && !request()->routeIs('security.verifikasi.scan')) ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg></div>
                    <span class="nav-text">Verifikasi Gerbang</span>
                </a>
            </li>
            <li>
                <a href="{{ route('security.verifikasi.scan') }}"
                    class="nav-link {{ request()->routeIs("security.verifikasi.scan") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 14.5v.01M12 18.5v.01M12 10.5v.01M16 18.5v.01M16 14.5v.01M16 10.5v.01M8 18.5v.01M8 14.5v.01M8 10.5v.01M4 11l.001-.001M4 15l.001-.001M4 19l.001-.001M20 19l.001-.001M20 15l.001-.001M20 11l.001-.001" />
                        </svg></div>
                    <span class="nav-text">Pindai QR</span>
                </a>
            </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
@hasanyrole('Super Admin|KAUR SDM')
@if(in_array(session('active_role') ?: auth()->user()->getRoleNames()->first(), ['Super Admin', 'KAUR SDM']))
    <li>
        <a href="{{ route('guru-piket-schedules.index') }}" class="nav-link {{ request()->routeIs('guru-piket-schedules.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></div>
                <span class="nav-text">Jadwal Guru Piket</span>
            </div>
        </a>
    </li>
    <li>
        <a href="{{ route('teacher-activity.index') }}" class="nav-link {{ request()->routeIs('teacher-activity.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m14-10 2 2 4-4M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg></div>
                <span class="nav-text">Status Keaktifan Pegawai</span>
            </div>
        </a>
    </li>
@endif
@endhasanyrole

{{-- ============================================================ --}}
{{-- ROLE: OSIS (PENGURUS OSIS) --}}
{{-- ============================================================ --}}
@role('OSIS')
@if(session('active_role') == 'OSIS')
    <div class="section-title">Menu Utama OSIS</div>
    <li>
        <a href="{{ route('osis.dashboard.index') }}" title="Dashboard OSIS"
            class="nav-link {{ request()->routeIs('osis.dashboard.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="nav-text">Dashboard OSIS</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.profile.edit') }}" title="Profil & Info OSIS"
            class="nav-link {{ request()->routeIs('osis.profile.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span class="nav-text">Profil & Visi Misi</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.pengurus.index') }}" title="Pengurus OSIS"
            class="nav-link {{ request()->routeIs('osis.pengurus.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <span class="nav-text">Daftar Pengurus</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.agenda.index') }}" title="Agenda & Proker"
            class="nav-link {{ request()->routeIs('osis.agenda.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="nav-text">Agenda & Kegiatan</span>
        </a>
    </li>

    <div class="section-title">Pemilihan Ketua OSIS</div>
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('osis.pilketos.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('osis.pilketos.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="nav-text">E-Voting Pilketos</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Calon Kandidat</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold"><span class="submenu-dot bg-amber-400"></span>Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold"><span class="submenu-dot bg-cyan-400"></span>Layar Live Count ↗</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">E-Voting Pilketos</div>
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}">Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}">Calon Kandidat</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}">DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}">Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}">Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold">Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold">Layar Live Count ↗</a>
        </div>
    </li>

    <div class="section-title">Halaman Publik</div>
    <li>
        <a href="{{ route('public.osis.index') }}" target="_blank" title="Lihat Halaman Publik OSIS"
            class="nav-link nav-link-inactive text-rose-300 hover:text-white">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </div>
            <span class="nav-text font-bold">Lihat Web OSIS ↗</span>
        </a>
    </li>
@endif
@endrole

{{-- ROLE: KAUR SDM --}}
{{-- ============================================================ --}}
@can('view sdm dashboard')
    @role('KAUR SDM')
    @if(session('active_role') == 'KAUR SDM')
            <li>
                <a href="{{ route('sdm.dashboard.index') }}"
                    class="nav-link {{ request()->routeIs("sdm.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                        </svg></div>
                    <span class="nav-text">Dashboard SDM</span>
                </a>
            </li>
            {{-- Absensi Saya --}}
            <li>
                <a href="{{ route('absensi-saya.index') }}"
                    class="nav-link {{ request()->routeIs('absensi-saya.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg></div>
                    <span class="nav-text">Absensi Saya</span>
                    <span class="nav-badge bg-teal-100 text-teal-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">GPS</span>
                </a>
            </li>
            @include('shared.fingerprint-saya-nav-link')
            <li>
                <a href="{{ route('sdm.calendar.index') }}"
                    class="nav-link {{ request()->routeIs('sdm.calendar.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                        </svg></div>
                    <span class="nav-text">Kalender</span>
                </a>
            </li>
            <li>
                <a href="{{ route('sdm.monitoring.index') }}"
                    class="nav-link {{ request()->routeIs("sdm.monitoring.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                        </svg></div>
                    <span class="nav-text">Monitoring Guru</span>
                </a>
            </li>
            @can('manage perizinan guru')
                <li>
                    <a href="{{ route('sdm.persetujuan-izin-guru.index') }}"
                        class="nav-link {{ request()->routeIs("sdm.persetujuan-izin-guru.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg></div>
                        <span class="nav-text">Persetujuan Izin Guru</span>
                    </a>
                </li>
            @endcan
            @can('view rekapitulasi sdm')
                <li>
                    <a href="{{ route('sdm.rekapitulasi.index') }}"
                        class="nav-link {{ request()->routeIs("sdm.rekapitulasi.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg></div>
                        <span class="nav-text">Rekapitulasi Laporan</span>
                    </a>
                </li>
            @endcan
            @can('manage nde referensi')
                <li>
                    <a href="{{ route('sdm.nde-referensi.index') }}"
                        class="nav-link {{ request()->routeIs("sdm.nde-referensi.*") ? "nav-link-active" : "nav-link-inactive" }}">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg></div>
                        <span class="nav-text">Referensi NDE</span>
                    </a>
                </li>
            @endcan

            {{-- ====== DAPODIK GURU (KAUR SDM) ====== --}}
            <li>
                <a href="{{ route('dapodik-guru.index') }}"
                    class="nav-link {{ request()->routeIs('dapodik-guru.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="nav-text">Dapodik Guru</span>
                </a>
            </li>

            <li>
                <a href="{{ route('dapodik-tpa.index') }}"
                    class="nav-link {{ request()->routeIs('dapodik-tpa.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87m-1-7.26a4 4 0 010 7.75"/>
                        </svg>
                    </div>
                    <span class="nav-text">Dapodik TPA</span>
                </a>
            </li>

            {{-- ====== MANAJEMEN PEGAWAI (KAUR SDM) ====== --}}
            <li>
                <a href="{{ route('manajemen-pegawai.index') }}"
                    class="nav-link {{ request()->routeIs('manajemen-pegawai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span class="nav-text">Manajemen Pegawai</span>
                </a>
            </li>

            <li class="submenu-dropdown" x-data="{ expanded: {{ request()->routeIs('fingerprint.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }" @mouseenter="updateFlyoutPosition()">
                <button @click="expanded = !expanded"
                    class="nav-link w-full {{ request()->routeIs('fingerprint.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="flex items-center">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm0 0v9m-5-7.5c-1.657 0-3 1.343-3 3V20m16 0v-4.5c0-1.657-1.343-3-3-3" />
                            </svg></div>
                        <span class="nav-text">Fingerprint</span>
                    </div>
                    <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="expanded" x-collapse class="submenu-card">
                    <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mesin Fingerprint</a>
                    <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Seting Waktu</a>
                    <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mapping Pegawai</a>
                    <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Log Absensi</a>
                    <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring Absensi</a>
                    <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Analisa Kehadiran</a>
                    <a href="{{ route('fingerprint.reports.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.reports.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Laporan Kehadiran</a>
                </div>
                <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                    <div class="submenu-flyout-title">Fingerprint</div>
                    <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}">Mesin Fingerprint</a>
                    <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}">Seting Waktu</a>
                    <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}">Mapping Pegawai</a>
                    <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}">Log Absensi</a>
                    <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}">Monitoring Absensi</a>
                    <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}">Analisa Kehadiran</a>
                    <a href="{{ route('fingerprint.reports.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.reports.*') ? 'submenu-item-active' : '' }}">Laporan Kehadiran</a>
                </div>
            </li>

            {{-- ====== TANDA TANGAN DIGITAL (KAUR SDM) ====== --}}
            <li>
                <a href="{{ route('tanda-tangan.index') }}"
                    class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="nav-text">Tanda Tangan Digital</span>
                </a>
            </li>

            {{-- ====== ABSENSI PEGAWAI (KAUR SDM) ====== --}}
            <div class="section-title">Absensi Pegawai</div>
            <li class="submenu-dropdown" x-data="{ expanded: {{ request()->routeIs('sdm.absensi*') || request()->routeIs('sdm.absensi-settings*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }" @mouseenter="updateFlyoutPosition()">
                <button @click="expanded = !expanded"
                    class="nav-link w-full {{ request()->routeIs('sdm.absensi*') || request()->routeIs('sdm.absensi-settings*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="flex items-center">
                        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg></div>
                        <span class="nav-text">Manaj. Absensi</span>
                    </div>
                    <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <!-- Inline Submenu -->
                <div x-show="expanded" x-collapse class="submenu-card">
                    <a href="{{ route('sdm.absensi.harian') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.harian') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring Harian</a>
                    <a href="{{ route('sdm.absensi.bulanan') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.bulanan') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Laporan Bulanan</a>
                    <a href="{{ route('sdm.absensi.rekapitulasi') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.rekapitulasi') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Rekapitulasi</a>
                    <a href="{{ route('sdm.absensi-settings.index') }}" class="submenu-item {{ request()->routeIs('sdm.absensi-settings.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Pengaturan</a>
                </div>
                <!-- Flyout Submenu -->
                <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                    <div class="submenu-flyout-title">Absensi Pegawai</div>
                    <a href="{{ route('sdm.absensi.harian') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.harian') ? 'submenu-item-active' : '' }}">Monitoring Harian</a>
                    <a href="{{ route('sdm.absensi.bulanan') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.bulanan') ? 'submenu-item-active' : '' }}">Laporan Bulanan</a>
                    <a href="{{ route('sdm.absensi.rekapitulasi') }}" class="submenu-item {{ request()->routeIs('sdm.absensi.rekapitulasi') ? 'submenu-item-active' : '' }}">Rekapitulasi</a>
                    <a href="{{ route('sdm.absensi-settings.index') }}" class="submenu-item {{ request()->routeIs('sdm.absensi-settings.*') ? 'submenu-item-active' : '' }}">Pengaturan</a>
                </div>
            </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: TATA USAHA --}}
{{-- ============================================================ --}}
@role('Tata Usaha')
@if(session('active_role') == 'Tata Usaha')
    <li>
        <a href="{{ route('tu.dashboard.index') }}"
            class="nav-link {{ request()->routeIs('tu.dashboard.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg></div>
            <span class="nav-text">Dashboard TU</span>
        </a>
    </li>
    @include('shared.fingerprint-saya-nav-link')
    <li>
        <a href="{{ route('tu.incoming.index') }}"
            class="nav-link {{ request()->routeIs('tu.incoming.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg></div>
            <span class="nav-text">Surat Masuk</span>
        </a>
    </li>
    <li>
        <a href="{{ route('tu.outgoing.index') }}"
            class="nav-link {{ request()->routeIs('tu.outgoing.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg></div>
            <span class="nav-text">Surat Keluar</span>
        </a>
    </li>
    <li>
        <a href="{{ route('tu.requests.index') }}"
            class="nav-link {{ request()->routeIs('tu.requests.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg></div>
            <span class="nav-text">Antrean Nomor</span>
            @php $pendingCount = \App\Models\TuLetterRequest::where('status', 'pending')->count(); @endphp
            @if($pendingCount > 0)
                <span
                    class="nav-badge bg-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">{{ $pendingCount }}</span>
            @endif
        </a>
    </li>
@endif
@endrole

{{-- ============================================================ --}}
{{-- ROLE: OPERATOR --}}
{{-- ============================================================ --}}
@can('view operator dashboard')
    @role('Operator')
    @if(session('active_role') == 'Operator')
        <li>
            <a href="{{ route('operator.dashboard.index') }}"
                class="nav-link {{ request()->routeIs("operator.dashboard.*") ? "nav-link-active" : "nav-link-inactive" }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg></div>
                <span class="nav-text">Dashboard Operator</span>
            </a>
        </li>
        @include('shared.fingerprint-saya-nav-link')

        <li>
            <a href="{{ route('operator.kartu-pelajar.index') }}"
                class="nav-link {{ request()->routeIs('operator.kartu-pelajar.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                </div>
                <span class="nav-text">Kartu Pelajar</span>
            </a>
        </li>
        <li>
            <a href="{{ route('monitoring.bimbingan-laporan.index') }}" title="Monitoring Bimbingan Laporan Prakerin"
                class="nav-link {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414A1 1 0 0117 7.414V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="nav-text">Monitoring Bimbingan PKL</span>
                <span class="nav-badge bg-rose-100 text-rose-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
            </a>
        </li>

        {{-- Dropdown Transkrip Nilai --}}
        <li class="submenu-dropdown"
            x-data="{ 
                expanded: {{ request()->routeIs(['operator.transcript.*']) ? 'true' : 'false' }},
                flyoutTop: 0,
                updateFlyoutPosition() {
                    const rect = this.$el.querySelector('button').getBoundingClientRect();
                    this.flyoutTop = rect.top;
                }
            }"
            @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs(['operator.transcript.*']) ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="nav-text">Transkrip Nilai</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="expanded" x-collapse class="submenu-card">
                <a href="{{ route('operator.transcript.mapel.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.mapel.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Mapel Transkrip
                </a>
                <a href="{{ route('operator.transcript.diploma-numbers.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.diploma-numbers.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Nomor Ijazah
                </a>
                <a href="{{ route('operator.transcript.grades.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.grades.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Nilai Transkrip
                </a>
                <a href="{{ route('operator.transcript.print.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.print.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Cetak Transkrip
                </a>
                <a href="{{ route('operator.transcript.config.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.config.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Config Transkrip
                </a>
            </div>

            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Transkrip Nilai</div>
                <a href="{{ route('operator.transcript.mapel.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.mapel.*') ? 'submenu-item-active' : '' }}">
                    Mapel Transkrip
                </a>
                <a href="{{ route('operator.transcript.diploma-numbers.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.diploma-numbers.*') ? 'submenu-item-active' : '' }}">
                    Nomor Ijazah
                </a>
                <a href="{{ route('operator.transcript.grades.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.grades.*') ? 'submenu-item-active' : '' }}">
                    Nilai Transkrip
                </a>
                <a href="{{ route('operator.transcript.print.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.print.*') ? 'submenu-item-active' : '' }}">
                    Cetak Transkrip
                </a>
                <a href="{{ route('operator.transcript.config.index') }}"
                    class="submenu-item {{ request()->routeIs('operator.transcript.config.*') ? 'submenu-item-active' : '' }}">
                    Config Transkrip
                </a>
            </div>
        </li>

        {{-- Dropdown Master Data --}}
        @can('view master data')
            <li class="submenu-dropdown"
                x-data="{ 
                                                                                                                                                                    expanded: {{ request()->routeIs(['master-data.kelas.*', 'master-data.siswa.*', 'master-data.rombel.*', 'master-data.alumni.*', 'master-data.student-registration.*']) ? 'true' : 'false' }},
                                                                                                                                                                    flyoutTop: 0,
                                                                                                                                                                    updateFlyoutPosition() {
                                                                                                                                                                        const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                                                                                        this.flyoutTop = rect.top;
                                                                                                                                                                    }
                                                                                                                                                                }"
                @mouseenter="updateFlyoutPosition()">
                <button @click="expanded = !expanded"
                    class="nav-link w-full {{ request()->routeIs(['master-data.kelas.*', 'master-data.siswa.*', 'master-data.rombel.*', 'master-data.alumni.*', 'master-data.student-registration.*']) ? 'nav-link-active' : 'nav-link-inactive' }}">
                    <div class="flex items-center">
                        <div class="nav-icon-container">
                            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <span class="nav-text">Master Data</span>
                    </div>
                    <svg :class="expanded ? 'rotate-180' : ''"
                        class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Inline Card Submenu -->
                <div x-show="expanded" x-collapse class="submenu-card">
                    @can('manage kelas')
                        <a href="{{ route('master-data.kelas.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.kelas.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>
                            Data Kelas
                        </a>
                    @endcan
                    @can('manage siswa')
                        <a href="{{ route('master-data.siswa.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.siswa.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>
                            Data Siswa
                        </a>
                    @endcan
                    <a href="{{ route('master-data.student-registration.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.student-registration.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Registrasi Siswa Baru
                    </a>
                    @can('manage rombel')
                        <a href="{{ route('master-data.rombel.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.rombel.*') ? 'submenu-item-active' : '' }}">
                            <span class="submenu-dot"></span>
                            Data Rombel
                        </a>
                    @endcan
                    <a href="{{ route('master-data.alumni.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.alumni.*') ? 'submenu-item-active' : '' }}">
                        <span class="submenu-dot"></span>
                        Data Alumni
                    </a>
                </div>

                <!-- Flyout Submenu -->
                <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                    <div class="submenu-flyout-title">Master Data</div>
                    @can('manage kelas')
                        <a href="{{ route('master-data.kelas.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.kelas.*') ? 'submenu-item-active' : '' }}">
                            Data Kelas
                        </a>
                    @endcan
                    @can('manage siswa')
                        <a href="{{ route('master-data.siswa.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.siswa.*') ? 'submenu-item-active' : '' }}">
                            Data Siswa
                        </a>
                    @endcan
                    <a href="{{ route('master-data.student-registration.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.student-registration.*') ? 'submenu-item-active' : '' }}">
                        Registrasi Siswa Baru
                    </a>
                    @can('manage rombel')
                        <a href="{{ route('master-data.rombel.index') }}"
                            class="submenu-item {{ request()->routeIs('master-data.rombel.*') ? 'submenu-item-active' : '' }}">
                            Data Rombel
                        </a>
                    @endcan
                    <a href="{{ route('master-data.alumni.index') }}"
                        class="submenu-item {{ request()->routeIs('master-data.alumni.*') ? 'submenu-item-active' : '' }}">
                        Data Alumni
                    </a>
                </div>
            </li>
        @endcan

        {{-- Dapodik Management --}}
        @can('manage dapodik')
            <li>
                <a href="{{ route('operator.dapodik.index') }}"
                    class="nav-link {{ request()->routeIs("operator.dapodik.index") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg></div>
                    <span class="nav-text">Manajemen Dapodik</span>
                </a>
            </li>
            <li>
                <a href="{{ route('operator.dapodik.submissions.index') }}"
                    class="nav-link {{ request()->routeIs("operator.dapodik.submissions.*") ? "nav-link-active" : "nav-link-inactive" }}">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg></div>
                    <span class="nav-text">Verifikasi Dapodik</span>
                    @php
                        $pendingCount = \App\Models\DapodikSubmission::where('status', 'pending')->count();
                    @endphp
                    @if ($pendingCount > 0)
                        <span
                            class="nav-badge bg-red-100 text-red-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>
        @endcan

        {{-- Dapodik Guru --}}
        <li>
            <a href="{{ route('dapodik-guru.index') }}"
                class="nav-link {{ request()->routeIs('dapodik-guru.index') || request()->routeIs('dapodik-guru.show') || request()->routeIs('dapodik-guru.edit') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="nav-text">Dapodik Guru</span>
            </a>
        </li>
        <li>
            <a href="{{ route('dapodik-tpa.index') }}"
                class="nav-link {{ request()->routeIs('dapodik-tpa.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m7-10a4 4 0 100-8 4 4 0 000 8zm13 10v-2a4 4 0 00-3-3.87m-1-7.26a4 4 0 010 7.75"/>
                    </svg>
                </div>
                <span class="nav-text">Dapodik TPA</span>
            </a>
        </li>
        {{-- Verifikasi Dapodik Guru (Operator only — not KAUR SDM) --}}
        @role('Operator')
        <li>
            <a href="{{ route('operator.dapodik-guru.submissions.index') }}"
                class="nav-link {{ request()->routeIs('operator.dapodik-guru.submissions.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="nav-text">Verifikasi Dapodik Guru</span>
                @php $pendingGuruCount = \App\Models\DapodikGuruSubmission::where('status', 'pending')->count(); @endphp
                @if($pendingGuruCount > 0)
                    <span class="nav-badge bg-amber-100 text-amber-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">{{ $pendingGuruCount }}</span>
                @endif
            </a>
        </li>
        @endrole

        {{-- Manajemen Pegawai --}}
        <li>
            <a href="{{ route('manajemen-pegawai.index') }}"
                class="nav-link {{ request()->routeIs('manajemen-pegawai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <span class="nav-text">Manajemen Pegawai</span>
            </a>
        </li>

        <li class="submenu-dropdown" x-data="{ expanded: {{ request()->routeIs('fingerprint.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }" @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs('fingerprint.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zm0 0v9m-5-7.5c-1.657 0-3 1.343-3 3V20m16 0v-4.5c0-1.657-1.343-3-3-3" />
                        </svg></div>
                    <span class="nav-text">Fingerprint</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>
            <div x-show="expanded" x-collapse class="submenu-card">
                <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mesin Fingerprint</a>
                <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Seting Waktu</a>
                <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Mapping Pegawai</a>
                <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Log Absensi</a>
                <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Monitoring Absensi</a>
                <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Analisa Kehadiran</a>
            </div>
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Fingerprint</div>
                <a href="{{ route('fingerprint.index') }}" class="submenu-item {{ request()->routeIs('fingerprint.index', 'fingerprint.create', 'fingerprint.edit') ? 'submenu-item-active' : '' }}">Mesin Fingerprint</a>
                <a href="{{ route('fingerprint.time-settings') }}" class="submenu-item {{ request()->routeIs('fingerprint.time-settings', 'fingerprint.time-settings.update') ? 'submenu-item-active' : '' }}">Seting Waktu</a>
                <a href="{{ route('fingerprint.mappings') }}" class="submenu-item {{ request()->routeIs('fingerprint.mappings') ? 'submenu-item-active' : '' }}">Mapping Pegawai</a>
                <a href="{{ route('fingerprint.logs') }}" class="submenu-item {{ request()->routeIs('fingerprint.logs', 'fingerprint.logs.detail') ? 'submenu-item-active' : '' }}">Log Absensi</a>
                <a href="{{ route('fingerprint.monitoring') }}" class="submenu-item {{ request()->routeIs('fingerprint.monitoring', 'fingerprint.monitoring.export') ? 'submenu-item-active' : '' }}">Monitoring Absensi</a>
                <a href="{{ route('fingerprint.analysis') }}" class="submenu-item {{ request()->routeIs('fingerprint.analysis', 'fingerprint.analysis.pdf') ? 'submenu-item-active' : '' }}">Analisa Kehadiran</a>
            </div>
        </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: PETUGAS UKS --}}
{{-- ============================================================ --}}
@can('view uks dashboard')
    @role('Petugas UKS')
    @if(session('active_role') == 'Petugas UKS')
        <li>
            <a href="{{ route('uks.records.index') }}"
                class="nav-link {{ request()->routeIs('uks.records.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m9-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="nav-text">Rekam Medis UKS</span>
            </a>
        </li>
        <li>
            <a href="{{ route('uks.eye-exams.index') }}"
                class="nav-link {{ request()->routeIs('uks.eye-exams.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="nav-text">Tes Kesehatan Mata</span>
            </a>
        </li>
        <li>
            <a href="{{ route('tanda-tangan.index') }}"
                class="nav-link {{ request()->routeIs('tanda-tangan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M4 20h4l10.5-10.5a2.5 2.5 0 10-3.536-3.536L4 16.928V20z" />
                    </svg>
                </div>
                <span class="nav-text">Tanda Tangan Digital</span>
            </a>
        </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: PRAKERIN (Koordinator) --}}
{{-- ============================================================ --}}
@can('manage prakerin')
    @role('Koordinator Prakerin')
    @if(session('active_role') == 'Koordinator Prakerin')
        <li class="submenu-dropdown" x-data="{ 
                                                                                                        expanded: {{ request()->routeIs('prakerin.*') ? 'true' : 'false' }},
                                                                                                        flyoutTop: 0,
                                                                                                        updateFlyoutPosition() {
                                                                                                            const rect = this.$el.querySelector('button').getBoundingClientRect();
                                                                                                            this.flyoutTop = rect.top;
                                                                                                        }
                                                                                                    }"
            @mouseenter="updateFlyoutPosition()">
            <button @click="expanded = !expanded"
                class="nav-link w-full {{ request()->routeIs('prakerin.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="flex items-center">
                    <div class="nav-icon-container">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="nav-text">Prakerin</span>
                </div>
                <svg :class="expanded ? 'rotate-180' : ''"
                    class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Inline Card Submenu -->
            <div x-show="expanded" x-collapse class="submenu-card">
                <a href="{{ route('prakerin.industri.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.industri.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Data Industri
                </a>
                <a href="{{ route('prakerin.penempatan.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.penempatan.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Penempatan Lama
                </a>
                <a href="{{ route('prakerin.pembimbing.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.pembimbing.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Data Pembimbing
                </a>
                <a href="{{ route('prakerin.rombel-pkl.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.rombel-pkl.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Rombel PKL
                </a>
                <a href="{{ route('prakerin.setting.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.setting.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Seting Jurnal PKL
                </a>
                <a href="{{ route('prakerin.absensi.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.absensi.*') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Rekap Absensi PKL
                </a>
                <a href="{{ route('prakerin.jurnal.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.jurnal.index') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Monitor Jurnal PKL
                </a>
                <a href="{{ route('prakerin.jurnal.analytics') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.jurnal.analytics') ? 'submenu-item-active' : '' }}">
                    <span class="submenu-dot"></span>
                    Analisis Keaktifan
                </a>
            </div>

            <!-- Flyout Submenu -->
            <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
                <div class="submenu-flyout-title">Prakerin</div>
                <a href="{{ route('prakerin.industri.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.industri.*') ? 'submenu-item-active' : '' }}">
                    Data Industri
                </a>
                <a href="{{ route('prakerin.penempatan.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.penempatan.*') ? 'submenu-item-active' : '' }}">
                    Penempatan Lama
                </a>
                <a href="{{ route('prakerin.pembimbing.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.pembimbing.*') ? 'submenu-item-active' : '' }}">
                    Data Pembimbing
                </a>
                <a href="{{ route('prakerin.rombel-pkl.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.rombel-pkl.*') ? 'submenu-item-active' : '' }}">
                    Rombel PKL
                </a>
                <a href="{{ route('prakerin.setting.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.setting.*') ? 'submenu-item-active' : '' }}">
                    Seting Jurnal PKL
                </a>
                <a href="{{ route('prakerin.absensi.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.absensi.*') ? 'submenu-item-active' : '' }}">
                    Rekap Absensi PKL
                </a>
                <a href="{{ route('prakerin.jurnal.index') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.jurnal.index') ? 'submenu-item-active' : '' }}">
                    Monitor Jurnal PKL
                </a>
                <a href="{{ route('prakerin.jurnal.analytics') }}"
                    class="submenu-item {{ request()->routeIs('prakerin.jurnal.analytics') ? 'submenu-item-active' : '' }}">
                    Analisis Keaktifan
                </a>
            </div>
        </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- ROLE: HUBIN SINERGI UP DAN ALUMNI & ADMINUP --}}
{{-- ============================================================ --}}
@if(in_array(session('active_role'), ['Hubin Sinergi UP dan Alumni', 'adminup']))
    <div class="section-title">Hubungan Industri</div>
    <li>
        <a href="{{ route('hubin.industri.index') }}" title="Kelola Data Industri Kerjasama Sekolah"
            class="nav-link {{ request()->routeIs('hubin.industri.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <span class="nav-text">Industri Kerjasama</span>
            <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">MITRA</span>
        </a>
    </li>
    <li>
        <a href="{{ route('hubin.rombel-pkl.index') }}" title="Kelola Rombel PKL & Mapping Siswa"
            class="nav-link {{ request()->routeIs('hubin.rombel-pkl.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <span class="nav-text">Rombel PKL</span>
            <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
        </a>
    </li>
    <li>
        <a href="{{ route('hubin.rapor-pkl.index') }}" title="Penilaian & Cetak PDF Rapor PKL Siswa"
            class="nav-link {{ request()->routeIs('hubin.rapor-pkl.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Rapor PKL</span>
            <span class="nav-badge bg-rose-100 text-rose-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">RAPOR</span>
        </a>
    </li>
    <li>
        <a href="{{ route('monitoring.bimbingan-laporan.index') }}" title="Monitoring Bimbingan Laporan Prakerin"
            class="nav-link {{ request()->routeIs('monitoring.bimbingan-laporan.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l3.414 3.414A1 1 0 0117 7.414V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span class="nav-text">Monitoring Bimbingan PKL</span>
            <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">PKL</span>
        </a>
    </li>
@endif

{{-- ============================================================ --}}
{{-- MENU UMUM --}}
{{-- ============================================================ --}}
@php
    $activeNavigationRole = session('active_role') ?: auth()->user()?->getRoleNames()->first();
    $canViewCctv = false;
    if (!in_array(\Illuminate\Support\Str::lower((string) $activeNavigationRole), ['siswa', 'student'], true)
        && \Illuminate\Support\Facades\Schema::hasTable('cctv_cameras')) {
        $canViewCctv = (strtolower((string) $activeNavigationRole) === 'super admin')
            || auth()->user()?->cctvCameras()->where('is_active', true)->exists();
    }
@endphp
@if($activeNavigationRole === 'TPA')
    <div class="section-title">Kehadiran Saya</div>
    @include('shared.fingerprint-saya-nav-link')
@endif
@if(!in_array(\Illuminate\Support\Str::lower((string) $activeNavigationRole), ['siswa', 'student'], true))
<div class="section-title">Kinerja Sekolah</div>
<li>
    <a href="{{ route('okr.index') }}"
        class="nav-link {{ request()->routeIs('okr.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
        </div>
        <span class="nav-text">Manajemen OKR</span>
        <span class="nav-badge bg-emerald-100 text-emerald-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">NEW</span>
    </a>
</li>
@if($activeNavigationRole === 'Kepala Sekolah')
    @foreach(\App\Http\Controllers\KepalaSekolah\MonitoringController::SECTIONS as $section => $label)
        <li>
            <a href="{{ route('kepala-sekolah.monitoring.index', $section) }}"
                class="nav-link {{ request()->routeIs('kepala-sekolah.monitoring.index') && request()->route('section') === $section ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6M9 12h6m-6 4h6M5 3h14v18H5z" /></svg></div>
                <span class="nav-text">{{ $label }}</span>
            </a>
        </li>
    @endforeach
@endif
@endif

@if($canViewCctv && $activeNavigationRole !== 'Kepala Sekolah')
<div class="section-title">Keamanan Sekolah</div>
<li>
    <a href="{{ route('cctv-live.index') }}"
        class="nav-link {{ request()->routeIs('cctv-live.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 10l4.5-2.5v9L15 14m-9 4h7a2 2 0 002-2V8a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
        </div>
        <span class="nav-text">CCTV Live</span>
        <span class="nav-badge ml-auto rounded-full bg-emerald-100 px-1.5 py-0.5 text-[10px] font-black text-emerald-700">LIVE</span>
    </a>
</li>
@endif

{{-- ============================================================ --}}
{{-- MENU: STELLA AI (Semua Role) --}}
{{-- ============================================================ --}}
@php
    $aiEnabled = ($appSetting?->stella_ai_enabled ?? false)
        && filled($appSetting?->stella_ai_base_url)
        && filled($appSetting?->stella_ai_api_key)
        && filled($appSetting?->stella_ai_chat_model);
@endphp
@if($aiEnabled || $activeNavigationRole === 'Kepala Sekolah')
<div class="section-title">Stella AI</div>
<li>
    <a href="{{ route('stella-ai.index') }}"
        class="nav-link {{ request()->routeIs('stella-ai.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
            </svg></div>
        <span class="nav-text">Stella AI</span>
        <span class="nav-badge bg-gradient-to-r from-purple-600 to-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">AI</span>
    </a>
</li>
@endif

<div class="section-title">Layanan Umum</div>
<li>
    <a href="{{ route('cloud-files.index') }}"
        class="nav-link {{ request()->routeIs('cloud-files.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
            </svg>
        </div>
        <span class="nav-text">Cloud Storage</span>
    </a>
</li>
<li>
    <a href="{{ route('gallery-photo.index') }}"
        class="nav-link {{ request()->routeIs('gallery-photo.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2 1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
        <span class="nav-text">Galery Photo</span>
    </a>
</li>
<li>
    <a href="{{ route('shortener.index') }}"
        class="nav-link {{ request()->routeIs('shortener.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
            </svg>
        </div>
        <span class="nav-text">URL Shortener</span>
    </a>
</li>
<li>
    <a href="{{ route('tes-iq.start') }}"
        class="nav-link {{ request()->routeIs('tes-iq.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
            </svg>
        </div>
        <span class="nav-text">Tes IQ</span>
    </a>
</li>

<div class="section-title">Layanan & Survei</div>
<li>
    <a href="{{ route('surveys.index') }}"
        class="nav-link {{ request()->routeIs('surveys.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <span class="nav-text">Survey Kepuasan</span>
    </a>
</li>

<li>
    <a href="{{ route('notted.landing') }}"
        class="nav-link {{ request()->routeIs('notted.landing') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <span class="nav-text">NOTTED Social</span>
        <span class="nav-badge bg-indigo-100 text-indigo-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">HOT</span>
    </a>
</li>

@if($activeNavigationRole !== 'Kepala Sekolah')
<li>
    <a href="{{ route('forum-stella.index') }}"
        class="nav-link {{ request()->routeIs('forum-stella.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </div>
        <span class="nav-text">Forum Stella</span>
        <span class="nav-badge bg-cyan-100 text-cyan-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">OPEN</span>
    </a>
</li>
@endif

<li>
    <a href="{{ route('notted.games') }}"
        class="nav-link {{ request()->routeIs('notted.games') ? 'nav-link-active' : 'nav-link-inactive' }}">
        <div class="nav-icon-container">
            <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 4a2 2 0 114 0v1a2 2 0 01-2 2H3a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1m-7 8a2 2 0 012-2h2a2 2 0 012 2v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3z" />
            </svg>
        </div>
        <span class="nav-text">Games</span>
        <span class="nav-badge bg-yellow-100 text-yellow-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">NEW</span>
    </a>
</li>

<div class="section-title">Komunikasi</div>
<li>
    <a href="{{ route('shared.nde.index') }}"
        class="nav-link {{ request()->routeIs("shared.nde.*") ? "nav-link-active" : "nav-link-inactive" }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg></div>
        <span class="nav-text">Nota Dinas</span>
    </a>
</li>

<li>
    <a href="{{ route('changelog.index') }}"
        class="nav-link {{ request()->routeIs("changelog.*") ? "nav-link-active" : "nav-link-inactive" }}">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg></div>
        <span class="nav-text">Change Log</span>
        <span
            class="nav-badge bg-blue-100 text-blue-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">v1.0</span>
    </a>
</li>

{{-- ============================================================ --}}
{{-- MENU: INVENTARIS ASET (Semua Role kecuali Siswa)            --}}
{{-- ============================================================ --}}
@if(!in_array(strtolower((string)($navActiveRoleName ?? '')), ['siswa', 'student'], true))
    <div class="section-title">Integrasi</div>
    <li>
        <a href="{{ route('inventaris-aset.index') }}" title="Inventaris Aset"
            class="nav-link {{ request()->routeIs('inventaris-aset.index') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <span class="nav-text">Inventaris Aset</span>
            <span class="nav-badge bg-orange-100 text-orange-700 text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto">API</span>
        </a>
    </li>
    <li>
        <a href="{{ route('inventaris-aset.borrow-history') }}" title="Riwayat Peminjaman Aset"
            class="nav-link {{ request()->routeIs('inventaris-aset.borrow-history') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="nav-text">Riwayat Peminjaman</span>
        </a>
    </li>

    @can('manage tu letter requests')
        <div class="section-title">Layanan Persuratan</div>
        <li>
            <a href="{{ route('correspondence.request') }}"
                class="nav-link {{ request()->routeIs('correspondence.request') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg></div>
                <span class="nav-text">Permohonan Nomor</span>
            </a>
        </li>
    @endcan
@endif

{{-- ============================================================ --}}
{{-- ROLE: KANTIN --}}
{{-- ============================================================ --}}
@can('view kantin dashboard')
    @role('Kantin')
    @if(session('active_role') == 'Kantin' || auth()->user()->roles->count() === 1)
        <li>
            <a href="{{ route('kantin.dashboard.index') }}"
                class="nav-link {{ request()->routeIs('kantin.dashboard.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <span class="nav-text">Dashboard Kantin</span>
            </a>
        </li>
        <li x-data="{ count: {{ \App\Models\KantinOrder::where('kantin_id', Auth::id())->where('status', 'pending')->count() }} }" @kantin-orders-updated.window="count = $event.detail.count">
            <a href="{{ route('kantin.orders.index') }}"
                class="nav-link {{ request()->routeIs('kantin.orders.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <span class="nav-text">Layanan Orderan</span>
                <span x-show="count > 0" x-text="count" class="nav-badge bg-red-500 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full ml-auto animate-pulse"></span>
            </a>
        </li>
        <li>
            <a href="{{ route('kantin.menu.index') }}"
                class="nav-link {{ request()->routeIs('kantin.menu.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <span class="nav-text">Katalog Makanan</span>
            </a>
        </li>
        <li class="h-px bg-gradient-to-r from-transparent via-slate-200/20 to-transparent mx-6 my-2"></li>
        <li>
            <a href="{{ route('kantin.settings.index') }}"
                class="nav-link {{ request()->routeIs('kantin.settings.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <span class="nav-text">Pengaturan Kantin</span>
            </a>
        </li>
    @endif
    @endrole
@endcan

{{-- ============================================================ --}}
{{-- KANTIN ONLINE (STUDENTS / STAFF) --}}
{{-- ============================================================ --}}
@if(session('active_role') != 'Kantin')
    <div class="section-title">Kantin Online</div>
    <li>
        <a href="{{ route('food-order.index') }}"
            class="nav-link {{ request()->routeIs('food-order.index', 'food-order.kantin') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <span class="nav-text">Pesan Makanan</span>
        </a>
    </li>
    <li>
        <a href="{{ route('food-order.history') }}"
            class="nav-link {{ request()->routeIs('food-order.history', 'food-order.success') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>
            <span class="nav-text">Riwayat Pesanan</span>
        </a>
    </li>
@endif

{{-- ============================================================ --}}
{{-- ROLE: KAPRODI --}}
{{-- ============================================================ --}}
@role('Kaprodi')
@if(session('active_role') == 'Kaprodi')
    <div class="section-title">Menu Utama</div>

    {{-- UKK Dropdown --}}
    <li class="submenu-dropdown"
        x-data="{
            expanded: {{ request()->routeIs(['kaprodi.ukk.*']) ? 'true' : 'false' }},
            flyoutTop: 0,
            updateFlyoutPosition() {
                const rect = this.$el.querySelector('button').getBoundingClientRect();
                this.flyoutTop = rect.top;
            }
        }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs(['kaprodi.ukk.*']) ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <span class="nav-text">UKK</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''"
                class="dropdown-arrow w-4 h-4 transition-transform transform text-white/60" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <!-- Inline Card Submenu (Expanded Sidebar) -->
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('kaprodi.ukk.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.index') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Set UKK
            </a>
            <a href="{{ route('kaprodi.ukk.instrumen.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.instrumen.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Set Instrumen Penilaian
            </a>
            <a href="{{ route('kaprodi.ukk.penguji.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.penguji.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Set Penguji
            </a>
            <a href="{{ route('kaprodi.ukk.rekap-nilai.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.rekap-nilai.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Rekap Nilai UKK
            </a>
            <a href="{{ route('kaprodi.ukk.monitoring-penguji.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.monitoring-penguji.*') ? 'submenu-item-active' : '' }}">
                <span class="submenu-dot"></span>
                Monitoring Penguji UKK
            </a>
        </div>

        <!-- Flyout Submenu (Collapsed Sidebar) -->
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">UKK</div>
            <a href="{{ route('kaprodi.ukk.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.index') ? 'submenu-item-active' : '' }}">
                Set UKK
            </a>
            <a href="{{ route('kaprodi.ukk.instrumen.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.instrumen.*') ? 'submenu-item-active' : '' }}">
                Set Instrumen Penilaian
            </a>
            <a href="{{ route('kaprodi.ukk.penguji.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.penguji.*') ? 'submenu-item-active' : '' }}">
                Set Penguji
            </a>
            <a href="{{ route('kaprodi.ukk.rekap-nilai.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.rekap-nilai.*') ? 'submenu-item-active' : '' }}">
                Rekap Nilai UKK
            </a>
            <a href="{{ route('kaprodi.ukk.monitoring-penguji.index') }}"
                class="submenu-item {{ request()->routeIs('kaprodi.ukk.monitoring-penguji.*') ? 'submenu-item-active' : '' }}">
                Monitoring Penguji UKK
            </a>
        </div>

        {{-- also expand when on instrumen pages --}}
    </li>
@endif
@endrole

{{-- ============================================================ --}}
{{-- ROLE: KAUR SPMB --}}
{{-- ============================================================ --}}
@hasanyrole('Kaur SPMB|KAUR SPMB|Super Admin')
@if(in_array(session('active_role') ?: (auth()->user() ? auth()->user()->getRoleNames()->first() : ''), ['Kaur SPMB', 'KAUR SPMB']))
    <div class="section-title">Menu Utama</div>
    <li>
        <a href="{{ route('kaur-spmb.jadwal-piket.index') }}" title="Jadwal Piket SPMB"
            class="nav-link {{ request()->routeIs('kaur-spmb.jadwal-piket.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <span class="nav-text">Jadwal Piket SPMB</span>
        </a>
    </li>
    <li>
        <a href="{{ route('kaur-spmb.absensi.index') }}" title="Kelola Absensi Piket SPMB"
            class="nav-link {{ request()->routeIs('kaur-spmb.absensi.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <span class="nav-text">Kelola Absensi Piket</span>
        </a>
    </li>
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('kaur-spmb.administrasi.*') ? 'true' : 'false' }}, flyoutTop: 0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button type="button" @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('kaur-spmb.administrasi.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="nav-text">Administrasi SPMB</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('kaur-spmb.administrasi.berita-acara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.berita-acara.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Berita Acara Piket</a>
            <a href="{{ route('kaur-spmb.administrasi.peserta-seleksi.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.peserta-seleksi.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Daftar Seleksi Peserta</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-wawancara.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Instrumen Wawancara</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-buta-warna.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-buta-warna.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Instrumen Tes Buta Warna</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-baca-quran.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-baca-quran.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Instrumen Tes Baca Al-Qur'an</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-tpa.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-tpa.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Instrumen Tes TPA</a>
            <a href="{{ route('kaur-spmb.administrasi.hasil-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.hasil-wawancara.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Hasil Wawancara</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">Administrasi SPMB</div>
            <a href="{{ route('kaur-spmb.administrasi.berita-acara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.berita-acara.*') ? 'submenu-item-active' : '' }}">Berita Acara Piket</a>
            <a href="{{ route('kaur-spmb.administrasi.peserta-seleksi.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.peserta-seleksi.*') ? 'submenu-item-active' : '' }}">Daftar Seleksi Peserta</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-wawancara.*') ? 'submenu-item-active' : '' }}">Instrumen Wawancara</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-buta-warna.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-buta-warna.*') ? 'submenu-item-active' : '' }}">Instrumen Tes Buta Warna</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-baca-quran.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-baca-quran.*') ? 'submenu-item-active' : '' }}">Instrumen Tes Baca Al-Qur'an</a>
            <a href="{{ route('kaur-spmb.administrasi.instrumen-tpa.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.instrumen-tpa.*') ? 'submenu-item-active' : '' }}">Instrumen Tes TPA</a>
            <a href="{{ route('kaur-spmb.administrasi.hasil-wawancara.index') }}" class="submenu-item {{ request()->routeIs('kaur-spmb.administrasi.hasil-wawancara.*') ? 'submenu-item-active' : '' }}">Hasil Wawancara</a>
        </div>
    </li>
@endif
@endhasanyrole

{{-- ============================================================ --}}
{{-- ROLE: OSIS (PENGURUS OSIS) --}}
{{-- ============================================================ --}}
@role('OSIS')
@if(session('active_role') == 'OSIS')
    <div class="section-title">Menu Utama OSIS</div>
    <li>
        <a href="{{ route('osis.dashboard.index') }}" title="Dashboard OSIS"
            class="nav-link {{ request()->routeIs('osis.dashboard.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <span class="nav-text">Dashboard OSIS</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.profile.edit') }}" title="Profil & Info OSIS"
            class="nav-link {{ request()->routeIs('osis.profile.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span class="nav-text">Profil & Visi Misi</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.pengurus.index') }}" title="Pengurus OSIS"
            class="nav-link {{ request()->routeIs('osis.pengurus.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <span class="nav-text">Daftar Pengurus</span>
        </a>
    </li>

    <li>
        <a href="{{ route('osis.agenda.index') }}" title="Agenda & Proker"
            class="nav-link {{ request()->routeIs('osis.agenda.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <span class="nav-text">Agenda & Kegiatan</span>
        </a>
    </li>

    <div class="section-title">Pemilihan Ketua OSIS</div>
    <li class="submenu-dropdown"
        x-data="{ expanded: {{ request()->routeIs('osis.pilketos.*') ? 'true' : 'false' }}, flyoutTop:0, updateFlyoutPosition(){ const r=this.$el.querySelector('button').getBoundingClientRect(); this.flyoutTop=r.top; } }"
        @mouseenter="updateFlyoutPosition()">
        <button @click="expanded = !expanded"
            class="nav-link w-full {{ request()->routeIs('osis.pilketos.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="flex items-center">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="nav-text">E-Voting Pilketos</span>
            </div>
            <svg :class="expanded ? 'rotate-180' : ''" class="dropdown-arrow w-4 h-4 transition-transform text-white/60 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
        <div x-show="expanded" x-collapse class="submenu-card">
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Calon Kandidat</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}"><span class="submenu-dot"></span>Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold"><span class="submenu-dot bg-amber-400"></span>Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold"><span class="submenu-dot bg-cyan-400"></span>Layar Live Count ↗</a>
        </div>
        <div class="submenu-flyout" :style="'top: ' + flyoutTop + 'px'">
            <div class="submenu-flyout-title">E-Voting Pilketos</div>
            <a href="{{ route('osis.pilketos.periode.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.periode.*') ? 'submenu-item-active' : '' }}">Periode & Timeline</a>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.kandidat.*') ? 'submenu-item-active' : '' }}">Calon Kandidat</a>
            <a href="{{ route('osis.pilketos.dpt.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.dpt.*') ? 'submenu-item-active' : '' }}">DPT & Kartu Barcode</a>
            <a href="{{ route('osis.pilketos.rekapitulasi.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.rekapitulasi.*') ? 'submenu-item-active' : '' }}">Hasil Rekapitulasi</a>
            <a href="{{ route('osis.pilketos.bilik.index') }}" class="submenu-item {{ request()->routeIs('osis.pilketos.bilik.*') ? 'submenu-item-active' : '' }}">Akses Bilik Suara</a>
            <a href="{{ route('pilketos.booth') }}" target="_blank" class="submenu-item text-amber-300 font-bold">Buka Bilik Suara ↗</a>
            <a href="{{ route('public.osis.live-count') }}" target="_blank" class="submenu-item text-cyan-300 font-bold">Layar Live Count ↗</a>
        </div>
    </li>

    <div class="section-title">Halaman Publik</div>
    <li>
        <a href="{{ route('public.osis.index') }}" target="_blank" title="Lihat Halaman Publik OSIS"
            class="nav-link nav-link-inactive text-rose-300 hover:text-white">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </div>
            <span class="nav-text font-bold">Lihat Web OSIS ↗</span>
        </a>
    </li>
@endif
@endrole

{{-- ============================================================ --}}
{{-- MENU: PENILAIAN SEMESTER --}}
{{-- ============================================================ --}}
@if(in_array(session('active_role'), ['Guru Kelas', 'Siswa', 'Operator', 'Super Admin', 'KAUR SDM']))
    <div class="section-title">Penilaian</div>
    <li>
        <a href="{{ route('penilaian.index') }}"
            class="nav-link {{ request()->routeIs('penilaian.index', 'penilaian.take') ? 'nav-link-active' : 'nav-link-inactive' }}">
            <div class="nav-icon-container">
                <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8l2 2 4-4" />
                </svg>
            </div>
            <span class="nav-text">Isi Penilaian</span>
        </a>
    </li>
    @if(in_array(session('active_role'), ['Operator', 'Super Admin', 'KAUR SDM']))
        <li>
            <a href="{{ route('penilaian.settings') }}"
                class="nav-link {{ request()->routeIs('penilaian.settings', 'penilaian.periods.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="nav-text">Seting Periode</span>
            </a>
        </li>
        <li>
            <a href="{{ route('penilaian.instruments') }}"
                class="nav-link {{ request()->routeIs('penilaian.instruments', 'penilaian.questions.*') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="nav-text">Instrumen</span>
            </a>
        </li>
        <li>
            <a href="{{ route('penilaian.report') }}"
                class="nav-link {{ request()->routeIs('penilaian.report', 'penilaian.certificate') ? 'nav-link-active' : 'nav-link-inactive' }}">
                <div class="nav-icon-container">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
                <span class="nav-text">Report</span>
            </a>
        </li>
    @endif
@endif



{{-- SEPARATOR & PROFILE MENU (Always Visible) --}}
<li class="h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent mx-6 my-4"></li>
<div class="section-title">Akun</div>

<li>
    <a href="{{ route('profile.edit') }}" title="Profile" class="nav-link nav-link-inactive">
        <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg></div>
        <span class="nav-text">Profile</span>
    </a>
</li>

<li>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" title="Keluar" class="nav-link nav-link-inactive w-full text-left">
            <div class="nav-icon-container"><svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7" />
                </svg></div>
            <span class="nav-text">Keluar</span>
        </button>
    </form>
</li>


<!-- Global Chat Notification Toast -->
<div class="fixed bottom-6 right-6 z-[200]">
    <template x-if="showToast">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-10 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="bg-white border border-gray-100 shadow-2xl rounded-2xl p-4 flex items-center gap-4 max-w-sm">
            <div
                class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-red-100 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-xs font-black text-gray-900 uppercase tracking-widest">Pesan Baru</p>
                <p class="text-sm text-gray-500 font-medium leading-tight">Ada pesan konsultasi baru masuk.</p>
            </div>
            <button @click="showToast = false" class="text-gray-300 hover:text-gray-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>


<script>
    function globalNotificationSystem() {
        return {
            unreadChatCount: 0,
            showToast: false,
            polling: null,

            init() {
                this.checkUnread();
                this.polling = setInterval(() => this.checkUnread(), 5000); // Poll every 5 seconds

                // Allow menu badges to listen to this data
                window.addEventListener('update-unread-chat', (e) => {
                    this.unreadChatCount = e.detail.count;
                });
            },

            async checkUnread() {
                try {
                    const response = await fetch('{{ route('api.chat.unread-count') }}', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json();

                    if (data.unread_count > this.unreadChatCount) {
                        // Only show toast if count increased AND we are not on chat page
                        if (!window.location.pathname.includes('/chat')) {
                            this.showToast = true;
                            setTimeout(() => { this.showToast = false; }, 5000);
                        }
                    }

                    this.unreadChatCount = data.unread_count;
                    // Provide the data globally by attaching to window or using a shared state
                    window.unreadChatCount = this.unreadChatCount;
                } catch (error) {
                    console.warn('Notification poll failed');
                }
            }

        }
    }
</script>
