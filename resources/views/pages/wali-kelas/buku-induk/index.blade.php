<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-gray-800 leading-tight">Buku Induk Peserta Didik</h2>
            <p class="text-xs text-gray-500">
                {{ $isGlobal ? 'Kelola dan cetak dokumen resmi Buku Induk seluruh peserta didik (Standar Pendidikan Nasional A4)' : 'Kelola dan cetak dokumen resmi Buku Induk peserta didik pada kelas binaan aktif' }}
            </p>
        </div>
    </x-slot>

    @php
        $routePrefix = $routePrefix ?? ($isGlobal ? 'buku-induk' : 'wali-kelas.buku-induk');
    @endphp

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-5">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if(!$isGlobal && $rombels->isEmpty())
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-xs text-amber-800">
                <strong class="font-bold">Kelas Binaan Belum Terdaftar:</strong> Akun Anda belum dipetakan sebagai Wali Kelas pada Rombongan Belajar Tahun Pelajaran aktif. Hubungi Waka Kesiswaan atau Operator untuk pemetaan Wali Kelas.
            </div>
        @endif

        {{-- Action Toolbar --}}
        <div class="bg-white rounded-xl border border-gray-200/80 px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200/70 text-[11px] font-bold">
                    {{ $isGlobal ? 'Akses Penuh (Lintas Kelas & Angkatan)' : 'Akses Khusus Wali Kelas (Hanya Kelas Binaan)' }}
                </span>
                @if($selectedRombel)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">
                        Kelas {{ $selectedRombel->kelas?->nama_kelas }} &bull; {{ $selectedRombel->tahunPelajaran?->tahun }}
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($selectedRombel)
                    <form method="POST" action="{{ route($routePrefix . '.sync-class', $selectedRombel) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-semibold shadow-sm transition-colors"
                                title="Tarik otomatis nilai semester, data Dapodik &amp; PKL untuk seluruh siswa di kelas ini">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Sinkron Data 1 Kelas</span>
                        </button>
                    </form>
                    <a href="{{ route($routePrefix . '.print-class', $selectedRombel) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Buku Induk 1 Kelas ({{ $selectedRombel->kelas?->nama_kelas }})</span>
                    </a>
                @elseif($isGlobal)
                    <span class="text-xs text-gray-500">Pilih kelas pada filter di bawah jika ingin menyinkronkan atau mencetak 1 kelas sekaligus.</span>
                @endif
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Siswa (Cakupan)</div>
                <div class="text-2xl font-black text-gray-900 mt-1 font-mono">{{ number_format($stats['total'] ?? 0) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Peserta didik sesuai filter kelas</div>
            </div>
            <div class="bg-white rounded-xl border border-emerald-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Buku Induk Lengkap</div>
                <div class="text-2xl font-black text-emerald-700 mt-1 font-mono">{{ number_format($stats['completed'] ?? 0) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Telah diverifikasi &amp; siap arsip</div>
            </div>
            <div class="bg-white rounded-xl border border-blue-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Dalam Proses</div>
                <div class="text-2xl font-black text-blue-700 mt-1 font-mono">{{ number_format($stats['in_progress'] ?? 0) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Sebagian data sudah terisi</div>
            </div>
            <div class="bg-white rounded-xl border border-amber-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Belum Dimulai</div>
                <div class="text-2xl font-black text-amber-700 mt-1 font-mono">{{ number_format($stats['not_started'] ?? 0) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Menggunakan data dasar Dapodik</div>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
            <form method="GET" action="{{ route($routePrefix . '.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                @if($isGlobal)
                    <div class="lg:col-span-2">
                        <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Tahun Pelajaran</label>
                        <select name="tahun_pelajaran_id" onchange="this.form.submit()"
                                class="w-full rounded-md border-gray-300 text-xs font-semibold py-2 focus:border-rose-500 focus:ring-rose-500">
                            <option value="all" @selected(request('tahun_pelajaran_id') === 'all')>Semua Tahun</option>
                            @foreach($tahunPelajarans as $tp)
                                <option value="{{ $tp->id }}" @selected($selectedTahunId === $tp->id && request('tahun_pelajaran_id') !== 'all')>
                                    {{ $tp->tahun }} ({{ $tp->semester }}){{ $tp->is_active ? ' ★' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="{{ $isGlobal ? 'lg:col-span-3' : 'lg:col-span-4' }}">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">
                        {{ $isGlobal ? 'Filter Kelas / Rombel' : 'Kelas Binaan' }}
                    </label>
                    <select name="rombel_id" class="w-full rounded-md border-gray-300 text-xs font-semibold py-2 focus:border-rose-500 focus:ring-rose-500">
                        @if($isGlobal)
                            <option value="all">-- Semua Kelas --</option>
                        @endif
                        @forelse($rombels as $rombel)
                            <option value="{{ $rombel->id }}" @selected($selectedRombel?->id === $rombel->id)>
                                {{ $rombel->kelas?->nama_kelas }} - {{ $rombel->tahunPelajaran?->tahun }} ({{ $rombel->siswa_count }} siswa)
                            </option>
                        @empty
                            @if(!$isGlobal)
                                <option value="">Belum ada kelas binaan aktif</option>
                            @endif
                        @endforelse
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Status Buku Induk</label>
                    <select name="book_status" class="w-full rounded-md border-gray-300 text-xs py-2 focus:border-rose-500 focus:ring-rose-500">
                        <option value="">Semua Status</option>
                        <option value="lengkap" @selected(request('book_status') === 'lengkap')>Lengkap</option>
                        <option value="proses" @selected(request('book_status') === 'proses')>Dalam Proses</option>
                        <option value="belum" @selected(request('book_status') === 'belum')>Belum Dimulai</option>
                    </select>
                </div>

                @if($isGlobal)
                    <div class="lg:col-span-2">
                        <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Status Siswa</label>
                        <select name="student_status" class="w-full rounded-md border-gray-300 text-xs py-2 focus:border-rose-500 focus:ring-rose-500">
                            <option value="all">Semua (Aktif &amp; Alumni)</option>
                            <option value="aktif" @selected(request('student_status') === 'aktif')>Siswa Aktif</option>
                            <option value="alumni" @selected(request('student_status') === 'alumni')>Alumni / Lulus</option>
                            <option value="mutasi" @selected(request('student_status') === 'mutasi')>Mutasi / Keluar</option>
                        </select>
                    </div>
                @endif

                <div class="{{ $isGlobal ? 'lg:col-span-3' : 'lg:col-span-6' }} flex items-end gap-2">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Cari Siswa</label>
                        <input name="search" value="{{ request('search') }}" placeholder="Nama, NIS, NISN, atau NIK..."
                               class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-rose-500 focus:ring-rose-500">
                    </div>
                    <button type="submit" class="px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'book_status', 'student_status', 'rombel_id', 'tahun_pelajaran_id']))
                        <a href="{{ route($routePrefix . '.index') }}" class="px-3 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table Daftar Siswa --}}
        <div class="overflow-hidden rounded-xl border border-gray-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                        <tr class="text-left font-bold uppercase tracking-wider text-gray-500">
                            <th class="px-5 py-3.5 w-12">No</th>
                            <th class="px-5 py-3.5">Peserta Didik</th>
                            <th class="px-5 py-3.5">Kelas</th>
                            <th class="px-5 py-3.5">Kelengkapan Dapodik</th>
                            <th class="px-5 py-3.5">Status Buku Induk</th>
                            <th class="px-5 py-3.5 text-right">Aksi &amp; Cetak PDF A4</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($students as $index => $student)
                            @php
                                $identityReady = filled($student->dapodik?->nisn) && filled($student->dapodik?->nik) && filled($student->dapodik?->no_kk);
                                $latestRombel = $student->rombels->first();
                                $kelasLabel = $latestRombel?->kelas?->nama_kelas ?? $student->dapodik?->rombel_saat_ini ?? '-';
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-mono text-gray-400">{{ $students->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-gray-900 text-sm">{{ $student->nama_lengkap }}</div>
                                    <div class="mt-0.5 text-[11px] font-mono text-gray-500">
                                        NIS: <strong class="text-gray-700">{{ $student->nis }}</strong>
                                        &bull; NISN: {{ $student->dapodik?->nisn ?: '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 font-mono font-bold text-[11px]">
                                        {{ $kelasLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[11px] font-bold {{ $identityReady ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $identityReady ? '✓ Identitas Lengkap' : '! Perlu Dilengkapi' }}
                                    </span>
                                    <div class="text-[10px] text-gray-400 mt-0.5 font-mono">
                                        NIK: {{ $student->dapodik?->nik ? 'Ada' : '-' }} &bull; KK: {{ $student->dapodik?->no_kk ? 'Ada' : '-' }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if($student->masterBook?->completed_at)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                            ● Lengkap
                                        </span>
                                    @elseif($student->masterBook)
                                        <span class="inline-flex items-center rounded-md bg-blue-50 border border-blue-200 px-2.5 py-1 text-[11px] font-bold text-blue-700">
                                            ◐ Dalam Proses
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-gray-100 border border-gray-200 px-2.5 py-1 text-[11px] font-bold text-gray-600">
                                            ○ Belum Dimulai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route($routePrefix . '.edit', $student) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors"
                                           title="Lengkapi &amp; Edit Buku Induk">
                                            <svg class="h-3.5 w-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 13H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Lengkapi</span>
                                        </a>
                                        <a href="{{ route($routePrefix . '.print-student', $student) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors"
                                           title="Pratinjau &amp; Cetak Buku Induk PDF A4">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-5h12v9H6v-9z"/></svg>
                                            <span>Cetak PDF</span>
                                        </a>
                                        <a href="{{ route($routePrefix . '.print-student', ['student' => $student->id, 'download' => 1]) }}"
                                           class="inline-flex items-center justify-center p-1.5 rounded-md bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 transition-colors"
                                           title="Unduh File PDF A4">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-14 text-center text-sm text-gray-500">
                                    Tidak ada data peserta didik yang sesuai dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students->hasPages())
                <div class="border-t border-gray-100 px-5 py-4">{{ $students->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
