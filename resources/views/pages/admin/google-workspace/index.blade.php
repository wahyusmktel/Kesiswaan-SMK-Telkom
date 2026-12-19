<x-app-layout>
    <div x-data="googleWorkspaceManager(@js($summary['domain'] ?? ''), @js($tab))" class="mx-auto max-w-[1600px] space-y-6">
        {{-- Header --}}
        <section class="overflow-hidden rounded-2xl bg-slate-950 p-6 text-white shadow-xl lg:p-8">
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2.5">
                        <span class="text-xs font-black uppercase tracking-wider text-red-400">Google Workspace for Education</span>
                        @if($summary['is_configured'])
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300 border border-emerald-500/30">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Terkonfigurasi ({{ $summary['domain'] }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/20 px-2.5 py-0.5 text-[11px] font-bold text-amber-300 border border-amber-500/30">
                                Belum Dikonfigurasi
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl font-black sm:text-3xl">Manajemen Akun Google Workspace</h1>
                    <p class="mt-2 max-w-3xl text-sm leading-6 text-slate-300">
                        Kelola akun Google Workspace sekolah langsung dari panel Super Admin: audit keterhubungan akun SISFO, buat akun baru, reset password, dan kontrol status aktif via Service Account Domain-Wide Delegation.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($summary['is_configured'])
                        <form method="POST" action="{{ route('super-admin.google-workspace.test') }}">
                            @csrf
                            <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-700 bg-slate-800 px-3.5 text-xs font-bold text-slate-200 hover:bg-slate-700 transition">
                                <svg class="h-4 w-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Test Koneksi
                            </button>
                        </form>
                        <form method="POST" action="{{ route('super-admin.google-workspace.refresh') }}">
                            @csrf
                            <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-700 bg-slate-800 px-3.5 text-xs font-bold text-slate-200 hover:bg-slate-700 transition">
                                <svg class="h-4 w-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Sinkron Direktori
                            </button>
                        </form>
                        <button type="button" @click="openCreateModal()" class="inline-flex h-10 items-center gap-2 rounded-xl bg-red-600 px-4 text-xs font-extrabold text-white hover:bg-red-500 transition shadow-lg">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Akun Google
                        </button>
                    @else
                        <button type="button" @click="activeTab = 'settings'" class="inline-flex h-10 items-center gap-2 rounded-xl bg-red-600 px-4 text-xs font-extrabold text-white hover:bg-red-500 transition shadow-lg">
                            Atur Service Account
                        </button>
                    @endif
                </div>
            </div>
        </section>

        {{-- Last Credentials Flash --}}
        @if(session('gws_last_credentials'))
            @php($creds = session('gws_last_credentials'))
            <section class="rounded-2xl border-2 border-emerald-300 bg-emerald-50 p-5 shadow-sm" x-data="{ show: true }" x-show="show">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block rounded-full bg-emerald-200 px-2.5 py-0.5 text-[10px] font-black uppercase text-emerald-900">{{ $creds['action'] }}</span>
                        <h2 class="mt-1 text-base font-black text-emerald-950">Kredensial Sementara Akun Google Workspace</h2>
                        <p class="text-xs text-emerald-800">Salin dan berikan kredensial berikut kepada pemilik akun. Password tidak disimpan di database SISFO.</p>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-700 hover:text-emerald-900 text-lg font-bold">&times;</button>
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl bg-white p-3 border border-emerald-200 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase text-slate-400">Email Google Workspace</p>
                            <p class="text-sm font-bold text-slate-900 truncate">{{ $creds['email'] }}</p>
                        </div>
                        <button type="button" @click="copyText(@js($creds['email']))" class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200">Salin</button>
                    </div>
                    <div class="rounded-xl bg-white p-3 border border-emerald-200 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase text-slate-400">Password Sementara</p>
                            <p class="text-sm font-mono font-bold text-slate-900 truncate">{{ $creds['password'] }}</p>
                        </div>
                        <button type="button" @click="copyText(@js($creds['password']))" class="rounded-lg bg-slate-100 px-2.5 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200">Salin</button>
                    </div>
                </div>
            </section>
        @endif

        {{-- API Error Alert --}}
        @if($apiError)
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 flex items-start gap-3">
                <svg class="h-5 w-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <p class="font-bold">Gagal mengambil data dari Google Workspace Admin SDK</p>
                    <p class="mt-0.5 text-xs">{{ $apiError }}</p>
                </div>
            </div>
        @endif

        {{-- Summary Cards --}}
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase text-slate-500">Pengguna SISFO (Filter)</p>
                <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($stats['total_sisfo_users']) }}</p>
                <p class="mt-1 text-xs text-slate-400">Total akun lokal pada filter aktif</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase text-emerald-600">Terintegrasi Workspace</p>
                <p class="mt-2 text-3xl font-black text-emerald-700">{{ number_format($stats['workspace_connected']) }}</p>
                <p class="mt-1 text-xs text-slate-400">Email SISFO aktif di Google Workspace</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase text-sky-600">SSO Google Tertaut</p>
                <p class="mt-2 text-3xl font-black text-sky-700">{{ number_format($stats['sso_linked']) }}</p>
                <p class="mt-1 text-xs text-slate-400">Sudah memiliki Google ID (`google_id`)</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase text-amber-600">Belum Ada di Workspace</p>
                <p class="mt-2 text-3xl font-black text-amber-700">{{ number_format($stats['missing_workspace']) }}</p>
                <p class="mt-1 text-xs text-slate-400">Total direktori Google: {{ number_format($stats['workspace_directory_total']) }}</p>
            </div>
        </section>

        {{-- Navigation Tabs --}}
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-2">
            <button type="button" @click="activeTab = 'audit'"
                :class="activeTab === 'audit' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                class="rounded-xl px-4 py-2 text-xs font-bold transition">
                Audit Integrasi Pengguna SISFO
            </button>
            <button type="button" @click="activeTab = 'directory'"
                :class="activeTab === 'directory' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                class="rounded-xl px-4 py-2 text-xs font-bold transition">
                Direktori Google Workspace ({{ number_format($stats['workspace_directory_total']) }})
            </button>
            <button type="button" @click="activeTab = 'settings'"
                :class="activeTab === 'settings' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                class="rounded-xl px-4 py-2 text-xs font-bold transition">
                Konfigurasi Service Account &amp; DWD
            </button>
        </div>

        {{-- TAB 1: AUDIT INTEGRASI PENGGUNA SISFO --}}
        <section x-show="activeTab === 'audit'" x-cloak class="space-y-4">
            <form method="GET" action="{{ route('super-admin.google-workspace.index') }}" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                <input type="hidden" name="tab" value="audit">
                <div class="grid gap-3 md:grid-cols-12 items-end">
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Cari Nama / Email</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Ketik nama atau email..."
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Filter Role</label>
                        <select name="role" class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                            <option value="">Semua Role</option>
                            @foreach($roles as $roleName)
                                <option value="{{ $roleName }}" @selected($roleFilter === $roleName)>{{ $roleName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Status Integrasi</label>
                        <select name="status" class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                            <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
                            <option value="connected" @selected($statusFilter === 'connected')>Punya Akun Workspace</option>
                            <option value="missing_workspace" @selected($statusFilter === 'missing_workspace')>Belum Ada di Workspace</option>
                            <option value="sso_linked" @selected($statusFilter === 'sso_linked')>SSO Google Tertaut</option>
                            <option value="unlinked_sso" @selected($statusFilter === 'unlinked_sso')>Workspace Ada, SSO Belum Tertaut</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800 transition">Filter</button>
                        @if($search || $roleFilter || $statusFilter !== 'all')
                            <a href="{{ route('super-admin.google-workspace.index') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Pengguna SISFO</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Status Google Workspace</th>
                                <th class="px-4 py-3">SSO (`google_id`)</th>
                                <th class="px-4 py-3">Org Unit &amp; Login Terakhir</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                @php($hasGws = $user->getAttribute('gws_exists'))
                                @php($isSuspended = $user->getAttribute('gws_suspended'))
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3">
                                        <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach($user->roles->take(3) as $r)
                                                <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">{{ $r->name }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        @if(!$summary['is_configured'])
                                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-500">Belum Dicek</span>
                                        @elseif($hasGws && $isSuspended)
                                            <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">Suspended</span>
                                        @elseif($hasGws)
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif di Workspace</span>
                                        @else
                                            <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">Belum Terdaftar</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($user->getAttribute('gws_sso_linked'))
                                            <span class="inline-flex items-center gap-1 rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-bold text-sky-700">Tertaut</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600">
                                        @if($hasGws)
                                            <p class="font-mono text-[11px] text-slate-700">{{ $user->getAttribute('gws_org_unit') ?: '/' }}</p>
                                            <p class="text-[11px] text-slate-400">
                                                Login: {{ $user->getAttribute('gws_last_login') ? \Carbon\Carbon::parse($user->getAttribute('gws_last_login'))->diffForHumans() : 'Belum pernah' }}
                                            </p>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if($summary['is_configured'])
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                @if($hasGws)
                                                    <button type="button"
                                                        @click="openResetModal(@js($user->email), @js($user->name))"
                                                        class="rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-bold text-amber-800 hover:bg-amber-100 transition">
                                                        Reset Password
                                                    </button>
                                                    <form method="POST" action="{{ route('super-admin.google-workspace.users.toggle-suspend') }}"
                                                        onsubmit="return confirm('{{ $isSuspended ? 'Aktifkan kembali akun ' . $user->email . '?' : 'Suspend akun ' . $user->email . '?' }}')">
                                                        @csrf
                                                        <input type="hidden" name="email" value="{{ $user->email }}">
                                                        <input type="hidden" name="suspended" value="{{ $isSuspended ? '0' : '1' }}">
                                                        <button type="submit"
                                                            class="rounded-lg border px-2.5 py-1 text-xs font-bold transition {{ $isSuspended ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                                            {{ $isSuspended ? 'Aktifkan' : 'Suspend' }}
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button"
                                                        @click="openCreateForUser(@js([
                                                            'id' => $user->id,
                                                            'name' => $user->name,
                                                            'email' => $user->email,
                                                        ]))"
                                                        class="rounded-lg bg-red-600 px-2.5 py-1 text-xs font-bold text-white hover:bg-red-500 transition">
                                                        Buat Akun Workspace
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Aktifkan integrasi dulu</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">Tidak ada pengguna SISFO yang sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                    <div class="border-t border-slate-100 px-4 py-3">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </section>

        {{-- TAB 2: DIREKTORI GOOGLE WORKSPACE --}}
        <section x-show="activeTab === 'directory'" x-cloak class="space-y-4">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-100 px-5 py-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Akun Direktori Google Workspace</h3>
                        <p class="text-xs text-slate-500">Menampilkan maksimal 100 akun teratas sesuai pencarian.</p>
                    </div>
                    @if($summary['is_configured'])
                        <button type="button" @click="openCreateModal()" class="rounded-xl bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-500">+ Tambah Akun</button>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-[11px] font-black uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Nama Lengkap</th>
                                <th class="px-4 py-3">Primary Email</th>
                                <th class="px-4 py-3">Org Unit</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Login Terakhir</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($directoryUsers as $gUser)
                                @php($gEmail = $gUser['primaryEmail'] ?? '')
                                @php($gName = $gUser['name']['fullName'] ?? $gEmail)
                                @php($gSuspended = (bool) ($gUser['suspended'] ?? false))
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 font-bold text-slate-900">{{ $gName }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $gEmail }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $gUser['orgUnitPath'] ?? '/' }}</td>
                                    <td class="px-4 py-3">
                                        @if($gSuspended)
                                            <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">Suspended</span>
                                        @else
                                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">Aktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-500">
                                        {{ !empty($gUser['lastLoginTime']) ? \Carbon\Carbon::parse($gUser['lastLoginTime'])->diffForHumans() : 'Belum pernah' }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" @click="openResetModal(@js($gEmail), @js($gName))"
                                                class="rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-bold text-amber-800 hover:bg-amber-100">
                                                Reset Password
                                            </button>
                                            <form method="POST" action="{{ route('super-admin.google-workspace.users.toggle-suspend') }}">
                                                @csrf
                                                <input type="hidden" name="email" value="{{ $gEmail }}">
                                                <input type="hidden" name="suspended" value="{{ $gSuspended ? '0' : '1' }}">
                                                <button type="submit"
                                                    class="rounded-lg border px-2.5 py-1 text-xs font-bold {{ $gSuspended ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                                    {{ $gSuspended ? 'Aktifkan' : 'Suspend' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-400">
                                        {{ $summary['is_configured'] ? 'Tidak ada data direktori yang cocok.' : 'Konfigurasi Service Account terlebih dahulu.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- TAB 3: KONFIGURASI SERVICE ACCOUNT & DWD --}}
        <section x-show="activeTab === 'settings'" x-cloak class="grid gap-6 lg:grid-cols-12 items-start">
            <form method="POST" action="{{ route('super-admin.google-workspace.settings.save') }}" enctype="multipart/form-data"
                class="lg:col-span-7 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-5">
                @csrf
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Pengaturan Service Account (DWD)</h3>
                        <p class="text-xs text-slate-500">Kredensial JSON dienkripsi aman di database menggunakan APP_KEY Laravel.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="google_workspace_enabled" value="1" @checked(old('google_workspace_enabled', $summary['enabled']))
                            class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <span class="text-xs font-bold text-slate-800">Aktifkan Integrasi</span>
                    </label>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Domain Google Workspace</label>
                        <input type="text" name="google_workspace_domain" value="{{ old('google_workspace_domain', $summary['domain'] ?? config('sso.google_workspace_domain')) }}"
                            placeholder="smktelkom-lpg.sch.id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Super Admin Google Workspace</label>
                        <input type="email" name="google_workspace_admin_email" value="{{ old('google_workspace_admin_email', $summary['admin_email']) }}"
                            placeholder="admin@smktelkom-lpg.sch.id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                        <p class="mt-1 text-[11px] text-slate-400">Akun Super Admin yang di-impersonate oleh Service Account.</p>
                    </div>
                </div>

                @if($summary['has_credentials'])
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 space-y-2 text-xs">
                        <p class="font-black text-emerald-900">Service Account JSON Sudah Tersimpan</p>
                        <div class="grid gap-2 sm:grid-cols-2 text-emerald-800">
                            <div><span class="font-semibold">Project ID:</span> {{ $summary['project_id'] ?: '-' }}</div>
                            <div><span class="font-semibold">Client Email:</span> {{ $summary['client_email'] }}</div>
                        </div>
                        @if($summary['client_id'])
                            <div class="pt-1 flex items-center justify-between gap-2 bg-white rounded-lg p-2 border border-emerald-200">
                                <span class="font-mono text-[11px] text-slate-800 break-all">Client ID (DWD): <strong>{{ $summary['client_id'] }}</strong></span>
                                <button type="button" @click="copyText(@js($summary['client_id']))" class="rounded bg-slate-100 px-2 py-1 text-[11px] font-bold text-slate-700 hover:bg-slate-200">Salin</button>
                            </div>
                        @endif
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Upload File JSON Service Account (.json)</label>
                    <input type="file" name="service_account_file" accept=".json,application/json"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-xl file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-xs file:font-bold file:text-slate-700 hover:file:bg-slate-200">
                    <p class="mt-1 text-[11px] text-slate-400">Kosongkan jika tidak ingin mengganti JSON yang sudah tersimpan.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Atau Tempel Isi JSON Service Account</label>
                    <textarea name="service_account_json" rows="4" placeholder='{"type": "service_account", "project_id": "...", ...}'
                        class="w-full rounded-xl border-slate-300 font-mono text-xs focus:border-red-500 focus:ring-red-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="submit" class="rounded-xl bg-red-600 px-5 py-2.5 text-xs font-extrabold text-white hover:bg-red-500 transition shadow-sm">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>

            {{-- Panduan Domain-Wide Delegation --}}
            <aside class="lg:col-span-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                <h3 class="text-sm font-black text-slate-900">Panduan Setup Domain-Wide Delegation</h3>
                <ol class="list-decimal list-inside space-y-2.5 text-xs leading-relaxed text-slate-600">
                    <li>Buka <strong>Google Cloud Console</strong> &rarr; aktifkan <strong>Admin SDK API</strong>.</li>
                    <li>Buat <strong>Service Account</strong> lalu buat Key baru bertipe <strong>JSON</strong>, kemudian upload di form sebelah kiri.</li>
                    <li>Buka <strong>Google Admin Console</strong> (<span class="font-mono">admin.google.com</span>) sebagai Super Admin.</li>
                    <li>Masuk ke menu <strong>Security &rarr; Access and data control &rarr; API controls &rarr; Manage Domain-Wide Delegation</strong>.</li>
                    <li>Klik <strong>Add new</strong>, masukkan <strong>Client ID</strong> Service Account, lalu tempelkan OAuth Scopes berikut:</li>
                </ol>
                <div class="rounded-xl bg-slate-900 p-3 text-slate-100">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400">OAuth Scopes (Wajib)</span>
                        <button type="button" @click="copyText(@js(implode(',', $requiredScopes)))" class="rounded bg-slate-800 px-2 py-0.5 text-[10px] font-bold text-slate-200 hover:bg-slate-700">Salin Scopes</button>
                    </div>
                    <code class="block break-all text-[11px] leading-relaxed text-emerald-300">{{ implode(',', $requiredScopes) }}</code>
                </div>
                <p class="text-[11px] text-slate-500">Setelah klik <strong>Authorize</strong> di Google Admin Console, klik tombol <strong>Test Koneksi</strong> di bagian atas halaman ini.</p>
            </aside>
        </section>

        {{-- MODAL TAMBAH AKUN GOOGLE WORKSPACE --}}
        <div x-show="createOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs">
            <div @click.away="createOpen = false" class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Buat Akun Google Workspace Baru</h3>
                        <p class="text-xs text-slate-500" x-text="createForm.user_id ? 'Menautkan dengan pengguna SISFO: ' + createForm.local_name : 'Membuat akun baru langsung di direktori Google Workspace'"></p>
                    </div>
                    <button type="button" @click="createOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('super-admin.google-workspace.users.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="user_id" x-model="createForm.user_id">

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Depan</label>
                            <input type="text" name="given_name" x-model="createForm.given_name" required
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Belakang</label>
                            <input type="text" name="family_name" x-model="createForm.family_name" required
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Primary Email Google Workspace</label>
                        <input type="email" name="primary_email" x-model="createForm.primary_email" required placeholder="nama@domain-sekolah.sch.id"
                            class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-red-500 focus:ring-red-500">
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Organizational Unit (OU)</label>
                            @if(!empty($orgUnits))
                                <select name="org_unit_path" x-model="createForm.org_unit_path" class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                                    <option value="/">/ (Root)</option>
                                    @foreach($orgUnits as $ou)
                                        <option value="{{ $ou['orgUnitPath'] ?? '/' }}">{{ $ou['orgUnitPath'] ?? '/' }} ({{ $ou['name'] ?? '' }})</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="text" name="org_unit_path" x-model="createForm.org_unit_path" placeholder="/"
                                    class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-red-500 focus:ring-red-500">
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Recovery Email (Opsional)</label>
                            <input type="email" name="recovery_email" x-model="createForm.recovery_email" placeholder="email.pribadi@gmail.com"
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-red-500 focus:ring-red-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal (Min. 8 karakter)</label>
                        <div class="flex gap-2">
                            <input type="text" name="password" x-model="createForm.password" required minlength="8"
                                class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-red-500 focus:ring-red-500">
                            <button type="button" @click="createForm.password = generatePassword()"
                                class="rounded-xl border border-slate-300 bg-slate-50 px-3 text-xs font-bold text-slate-700 hover:bg-slate-100 whitespace-nowrap">
                                Generate
                            </button>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs text-slate-700">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="change_password_at_next_login" value="1" checked class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                            <span>Wajibkan user mengganti password saat login pertama</span>
                        </label>
                        <label x-show="createForm.user_id" class="flex items-center gap-2">
                            <input type="checkbox" name="sync_local_user" value="1" checked class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                            <span>Perbarui email &amp; tautkan Google ID pada akun SISFO pengguna ini</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="createOpen = false" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-xs font-extrabold text-white hover:bg-red-500">Buat Akun</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL RESET PASSWORD --}}
        <div x-show="resetOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs">
            <div @click.away="resetOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">Reset Password Google Workspace</h3>
                        <p class="text-xs text-slate-500" x-text="resetForm.name + ' (' + resetForm.email + ')'"></p>
                    </div>
                    <button type="button" @click="resetOpen = false" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
                </div>

                <form method="POST" action="{{ route('super-admin.google-workspace.users.reset-password') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="email" x-model="resetForm.email">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Min. 8 karakter)</label>
                        <div class="flex gap-2">
                            <input type="text" name="new_password" x-model="resetForm.new_password" required minlength="8"
                                class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-red-500 focus:ring-red-500">
                            <button type="button" @click="resetForm.new_password = generatePassword()"
                                class="rounded-xl border border-slate-300 bg-slate-50 px-3 text-xs font-bold text-slate-700 hover:bg-slate-100 whitespace-nowrap">
                                Generate
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="change_password_at_next_login" value="1" checked class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <span>Wajibkan user ganti password saat login berikutnya</span>
                    </label>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" @click="resetOpen = false" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-extrabold text-white hover:bg-amber-500">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function googleWorkspaceManager(defaultDomain, initialTab) {
            return {
                activeTab: initialTab || 'audit',
                defaultDomain: defaultDomain || '',
                createOpen: false,
                resetOpen: false,
                createForm: {
                    user_id: '',
                    local_name: '',
                    given_name: '',
                    family_name: '',
                    primary_email: '',
                    org_unit_path: '/',
                    recovery_email: '',
                    password: '',
                },
                resetForm: {
                    email: '',
                    name: '',
                    new_password: '',
                },
                generatePassword() {
                    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$';
                    let out = '';
                    for (let i = 0; i < 12; i++) {
                        out += chars.charAt(Math.floor(Math.random() * chars.length));
                    }
                    return out;
                },
                openCreateModal() {
                    this.createForm = {
                        user_id: '',
                        local_name: '',
                        given_name: '',
                        family_name: '',
                        primary_email: this.defaultDomain ? '@' + this.defaultDomain : '',
                        org_unit_path: '/',
                        recovery_email: '',
                        password: this.generatePassword(),
                    };
                    this.createOpen = true;
                },
                openCreateForUser(user) {
                    const parts = String(user.name || '').trim().split(/\s+/).filter(Boolean);
                    const givenName = parts.shift() || 'Pengguna';
                    const familyName = parts.length ? parts.join(' ') : givenName;
                    const localPart = String(user.email || '').split('@')[0] || givenName.toLowerCase().replace(/[^a-z0-9]/g, '');
                    const suggestedEmail = this.defaultDomain ? `${localPart}@${this.defaultDomain}` : (user.email || '');

                    this.createForm = {
                        user_id: user.id,
                        local_name: user.name,
                        given_name: givenName,
                        family_name: familyName,
                        primary_email: suggestedEmail,
                        org_unit_path: '/',
                        recovery_email: '',
                        password: this.generatePassword(),
                    };
                    this.createOpen = true;
                },
                openResetModal(email, name) {
                    this.resetForm = {
                        email: email,
                        name: name || email,
                        new_password: this.generatePassword(),
                    };
                    this.resetOpen = true;
                },
                copyText(text) {
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text);
                    } else {
                        const input = document.createElement('textarea');
                        input.value = text;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        input.remove();
                    }
                }
            };
        }
    </script>
</x-app-layout>
