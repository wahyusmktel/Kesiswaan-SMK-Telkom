<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Stella Access Card</h2>
    </x-slot>

    <div class="py-6" x-data="kartuAksesData(@js($siswa->pluck('id')->values()))">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
        
            {{-- Header --}}
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Stella Access Card</h1>
                    <p class="text-sm text-gray-500">Generate kartu akses siswa dengan barcode</p>
                </div>
            </div>

            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between gap-2">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
                </div>
            @endif

            {{-- Pengaturan Penandatangan (Kepala Sekolah) --}}
            @php
                $sourceLabels = [
                    'manual'   => 'Disetel Manual',
                    'dapodik'  => 'Otomatis (Dapodik)',
                    'role'     => 'Otomatis (Role Kepala Sekolah Murni)',
                    'fallback' => 'Fallback Role',
                    'none'     => 'Belum Ditemukan',
                ];
                $sourceText = $sourceLabels[$kepsekData['source'] ?? 'none'] ?? 'Otomatis';
            @endphp
            <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-5"
                 x-data="{
                    searchKepsek: '',
                    selectedId: @js((string) ($selectedPrincipalId ?? '')),
                    options: @js($guruUsers),
                    get filteredOptions() {
                        const q = (this.searchKepsek || '').trim().toLowerCase();
                        if (!q) return this.options;
                        return this.options.filter(o =>
                            (o.nama || '').toLowerCase().includes(q) ||
                            (o.nip || '').toLowerCase().includes(q)
                        );
                    }
                 }">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Penandatangan Kartu (Kepala Sekolah)</span>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ ($kepsekData['source'] ?? '') === 'manual' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                {{ $sourceText }}
                            </span>
                            @if(!empty($kepsekData['auto_sign_kartu']))
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ● Auto-TTD Kartu Pelajar Aktif
                                </span>
                            @elseif(!empty($kepsekData['has_signature']))
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200" title="Kepala Sekolah perlu mengaktifkan opsi Auto-TTD Kartu Pelajar di menu Tanda Tangan Digital">
                                    ○ TTD Digital Siap (Auto-TTD Kartu Belum Aktif)
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    ○ TTD Digital Belum Aktif
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            <div>
                                <div class="text-sm font-black text-gray-900">{{ $kepsekData['nama'] }}</div>
                                <div class="text-xs font-mono text-gray-500">
                                    NIP: {{ $kepsekData['nip'] }}
                                    &bull; {{ $kepsekData['kota'] ?? 'Pringsewu' }}{{ !empty($kepsekData['tanggal_text']) ? ', ' . $kepsekData['tanggal_text'] : '' }}
                                </div>
                            </div>
                            @if(!empty($kepsekData['signature_url']))
                                <img src="{{ $kepsekData['signature_url'] }}" alt="TTD Kepala Sekolah" class="h-9 max-w-[110px] object-contain border border-gray-200 rounded bg-gray-50 px-1.5 py-0.5">
                            @endif
                        </div>
                    </div>

                    <form method="POST" action="{{ route('kesiswaan.kartu-akses.set-kepala-sekolah') }}" class="flex flex-col md:flex-row items-stretch md:items-end gap-2 lg:w-auto w-full flex-wrap">
                        @csrf
                        <div class="md:w-40">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">Cari Nama / NIP</label>
                            <input type="text" x-model="searchKepsek" placeholder="Filter..."
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="md:w-64">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">Pilih Kepala Sekolah</label>
                            <select name="principal_user_id" x-model="selectedId"
                                    class="w-full rounded-md border-gray-300 text-xs font-semibold py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Deteksi Otomatis (Dapodik / Role Murni) --</option>
                                <template x-for="opt in filteredOptions" :key="opt.user_id">
                                    <option :value="String(opt.user_id)"
                                            :selected="String(opt.user_id) === String(selectedId)"
                                            x-text="opt.nama + ' (' + opt.nip + ')' + (opt.has_signature ? ' ✓ TTD Digital' : '')">
                                    </option>
                                </template>
                            </select>
                        </div>
                        <div class="md:w-40">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">Gelar (Opsional)</label>
                            <input type="text" name="principal_title" value="{{ old('principal_title', $principalTitle) }}"
                                   placeholder="Contoh: S.Kom., Gr."
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="md:w-36">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">Nama Kota</label>
                            <input type="text" name="kartu_akses_kota" value="{{ old('kartu_akses_kota', $kartuKota) }}"
                                   placeholder="Pringsewu"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="md:w-40">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-1">Tanggal Kartu</label>
                            <input type="date" name="kartu_akses_tanggal" value="{{ old('kartu_akses_tanggal', $kartuTanggal) }}"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                Simpan
                            </button>
                            @if($selectedPrincipalId || $principalTitle)
                                <button type="submit"
                                        onclick="this.form.principal_user_id.value=''; this.form.principal_title.value='';"
                                        class="px-3 py-2 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors"
                                        title="Kembalikan Kepala Sekolah ke deteksi otomatis">
                                    Otomatis
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Filter Section --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <form method="GET" action="{{ route('kesiswaan.kartu-akses.index') }}" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Filter Kelas</label>
                        <select name="rombel_id" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($rombels as $rombel)
                                <option value="{{ $rombel->id }}" {{ request('rombel_id') == $rombel->id ? 'selected' : '' }}>
                                    {{ $rombel->kelas->nama_kelas ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari Siswa</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau NIPD..."
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Desain Kartu</label>
                        <select name="design" x-model="design" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="standard">Standard (Full ID Card)</option>
                            <option value="minimalist">Minimalist (Short & Barcode Only)</option>
                            <option value="standar_ts">Standar TS (Desain Resmi SMK Telkom)</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('kesiswaan.kartu-akses.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Mass Print Section --}}
            @if(request('rombel_id'))
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h3 class="text-lg font-semibold">Cetak Masal</h3>
                        <p class="text-indigo-100 text-sm">Cetak semua kartu untuk kelas yang dipilih dalam format A4</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form action="{{ route('kesiswaan.kartu-akses.cetak-masal') }}" method="POST" target="_blank">
                            @csrf
                            <input type="hidden" name="rombel_id" value="{{ request('rombel_id') }}">
                            <input type="hidden" name="design" :value="design">
                            <button type="submit" class="px-5 py-2.5 bg-white text-indigo-700 font-semibold rounded-md hover:bg-indigo-50 transition-colors flex items-center gap-2 shadow-sm text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Cetak Kartu Masal (A4)
                            </button>
                        </form>
                        <form action="{{ route('kesiswaan.kartu-akses.cetak-masal') }}" method="POST" target="_blank">
                            @csrf
                            <input type="hidden" name="rombel_id" value="{{ request('rombel_id') }}">
                            <input type="hidden" name="design" :value="design">
                            <input type="hidden" name="auto_zip" value="png">
                            <button type="submit" class="px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold rounded-md transition-colors flex items-center gap-1.5 shadow-sm text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Download ZIP Kelas (PNG)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            {{-- Selection Action Bar --}}
            <div x-show="selectedIds.length > 0" x-cloak
                 class="bg-indigo-50 border border-indigo-200 rounded-xl px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5 text-xs text-indigo-900">
                    <span class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-md bg-indigo-600 text-white font-black font-mono" x-text="selectedIds.length"></span>
                    <div>
                        <div class="font-bold">Siswa dipilih untuk dicetak</div>
                        <div class="text-[11px] text-indigo-700">Pilihan tetap tersimpan meski Anda berpindah halaman atau mencari siswa lain.</div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('kesiswaan.kartu-akses.cetak-masal') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="siswa_ids" :value="selectedIds.join(',')">
                        <input type="hidden" name="design" :value="design">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Cetak Terpilih (A4)</span>
                        </button>
                    </form>
                    <form action="{{ route('kesiswaan.kartu-akses.cetak-masal') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="siswa_ids" :value="selectedIds.join(',')">
                        <input type="hidden" name="design" :value="design">
                        <input type="hidden" name="auto_zip" value="png">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Download ZIP (PNG)</span>
                        </button>
                    </form>
                    <form action="{{ route('kesiswaan.kartu-akses.cetak-masal') }}" method="POST" target="_blank">
                        @csrf
                        <input type="hidden" name="siswa_ids" :value="selectedIds.join(',')">
                        <input type="hidden" name="design" :value="design">
                        <input type="hidden" name="auto_zip" value="jpg">
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Download ZIP (JPG)</span>
                        </button>
                    </form>
                    <button type="button" @click="clearAll()"
                            class="px-3 py-2 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                        Bersihkan
                    </button>
                </div>
            </div>

            {{-- Student Table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="pl-6 pr-2 py-4 w-10">
                                    <input type="checkbox"
                                           :checked="allPageSelected"
                                           @change="togglePage($event.target.checked)"
                                           title="Pilih semua di halaman ini"
                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Siswa</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">NIPD</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($siswa as $s)
                            <tr class="hover:bg-gray-50 transition-colors" :class="isSelected({{ $s->id }}) ? 'bg-indigo-50/40' : ''">
                                <td class="pl-6 pr-2 py-4">
                                    <input type="checkbox"
                                           :checked="isSelected({{ $s->id }})"
                                           @change="toggleOne({{ $s->id }}, $event.target.checked)"
                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                            {{ strtoupper(substr($s->nama_lengkap, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $s->nama_lengkap }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm text-gray-600 bg-gray-100 px-2 py-1 rounded">{{ $s->nis }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $s->rombels->first()?->kelas?->nama_kelas ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a :href="'{{ route('kesiswaan.kartu-akses.show', $s) }}?design=' + design" 
                                            class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Preview">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a :href="'{{ route('kesiswaan.kartu-akses.cetak', $s) }}?design=' + design" target="_blank"
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Cetak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <p class="text-gray-500">Tidak ada data siswa</p>
                                        <p class="text-sm text-gray-400">Silakan pilih kelas atau ubah filter pencarian</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($siswa->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $siswa->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <script>
    function kartuAksesData(pageIds = []) {
        const storageKey = 'kartu_akses_selected_ids';
        let saved = [];
        try {
            const raw = sessionStorage.getItem(storageKey);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) saved = parsed.map(Number).filter(Boolean);
            }
        } catch (e) {}

        return {
            pageIds: (pageIds || []).map(Number),
            selectedIds: saved,
            design: '{{ request('design', 'standard') }}',

            save() {
                try {
                    sessionStorage.setItem(storageKey, JSON.stringify(this.selectedIds));
                } catch (e) {}
            },

            isSelected(id) {
                return this.selectedIds.includes(Number(id));
            },

            get allPageSelected() {
                return this.pageIds.length > 0 && this.pageIds.every(id => this.selectedIds.includes(id));
            },

            toggleOne(id, checked) {
                id = Number(id);
                if (checked) {
                    if (!this.selectedIds.includes(id)) this.selectedIds.push(id);
                } else {
                    this.selectedIds = this.selectedIds.filter(x => x !== id);
                }
                this.save();
            },

            togglePage(checked) {
                if (checked) {
                    this.pageIds.forEach(id => {
                        if (!this.selectedIds.includes(id)) this.selectedIds.push(id);
                    });
                } else {
                    this.selectedIds = this.selectedIds.filter(id => !this.pageIds.includes(id));
                }
                this.save();
            },

            clearAll() {
                this.selectedIds = [];
                this.save();
            }
        }
    }
    </script>
</x-app-layout>
