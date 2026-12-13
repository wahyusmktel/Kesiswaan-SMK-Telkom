<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-lg text-gray-800 leading-tight">Rapor PKL (Praktik Kerja Lapangan)</h2>
            <p class="text-xs text-gray-500">Kelola penilaian Tujuan Pembelajaran PKL, ketidakhadiran, dan cetak PDF Rapor PKL standar e-Rapor SMK</p>
        </div>
    </x-slot>

    <div class="py-6 w-full" x-data="raporPklIndexApp(@js($students->pluck('id')->values()))">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Action Toolbar & Collapsible Pengaturan Seragam --}}
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200/70 text-[11px] font-bold">
                            Tahun Ajaran {{ $defaultMeta['tahun_ajaran'] }}
                        </span>
                        <span class="text-xs text-gray-500">
                            {{ $defaultMeta['kota_rapor'] }}, {{ \Carbon\Carbon::parse($defaultMeta['tanggal_rapor'])->locale('id')->translatedFormat('j F Y') }}
                            &bull; Kepsek: <strong class="text-gray-800">{{ $defaultMeta['kepala_sekolah_nama'] }}</strong>
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if(request('kelas'))
                            <a href="{{ route('hubin.rapor-pkl.bulk-pdf', ['kelas' => request('kelas')]) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Cetak PDF Kelas {{ request('kelas') }}</span>
                            </a>
                        @endif

                        @if(request('prakerin_rombel_id'))
                            <a href="{{ route('hubin.rapor-pkl.bulk-pdf', ['prakerin_rombel_id' => request('prakerin_rombel_id')]) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Cetak PDF 1 Rombel PKL</span>
                            </a>
                        @endif

                        <button type="button" @click="showGlobalConfig = !showGlobalConfig"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Pengaturan Tanggal &amp; Penandatangan</span>
                        </button>
                    </div>
                </div>

                {{-- Panel Pengaturan Global Rapor PKL --}}
                <div x-show="showGlobalConfig" x-cloak class="border-t border-gray-100 bg-gray-50/70 p-4">
                    <form method="POST" action="{{ route('hubin.rapor-pkl.apply-bulk-meta') }}" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-12 gap-3 items-end">
                        @csrf
                        <input type="hidden" name="target_kelas" value="{{ request('kelas') }}">
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" value="{{ $defaultMeta['tahun_ajaran'] }}" required placeholder="2024/2025"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Kota Cetak</label>
                            <input type="text" name="kota_rapor" value="{{ $defaultMeta['kota_rapor'] }}" required placeholder="Pringsewu"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Tanggal Rapor</label>
                            <input type="date" name="tanggal_rapor" value="{{ $defaultMeta['tanggal_rapor'] }}" required
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Nama Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah_nama" value="{{ $defaultMeta['kepala_sekolah_nama'] }}" required
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">NIP Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah_nip" value="{{ $defaultMeta['kepala_sekolah_nip'] }}"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Teks Footer Kanan</label>
                            <input type="text" name="footer_right_text" value="{{ $defaultMeta['footer_right_text'] }}"
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <div class="lg:col-span-12 flex items-center justify-between pt-1">
                            <span class="text-[11px] text-gray-500">
                                Pengaturan ini menjadi default rapor baru &amp; menyeragamkan {{ request('kelas') ? 'rapor kelas ' . request('kelas') : 'seluruh rapor PKL yang sudah dibuat' }}.
                            </span>
                            <button type="submit" class="px-4 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors">
                                Simpan &amp; Seragamkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- KPI Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Siswa PKL</div>
                    <div class="text-2xl font-black text-gray-900 mt-1 font-mono">{{ number_format($totalSiswaPkl) }}</div>
                    <div class="text-[11px] text-gray-500 mt-0.5">Peserta didik tingkat akhir / PKL</div>
                </div>
                <div class="bg-white rounded-xl border border-emerald-200/80 p-4 shadow-sm">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Sudah Dinilai</div>
                    <div class="text-2xl font-black text-emerald-700 mt-1 font-mono">{{ number_format($totalSudahDinilai) }}</div>
                    <div class="text-[11px] text-gray-500 mt-0.5">Skor Tujuan Pembelajaran terisi</div>
                </div>
                <div class="bg-white rounded-xl border border-amber-200/80 p-4 shadow-sm">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Belum Dinilai</div>
                    <div class="text-2xl font-black text-amber-700 mt-1 font-mono">{{ number_format($totalBelumDinilai) }}</div>
                    <div class="text-[11px] text-gray-500 mt-0.5">Menunggu pengisian nilai rapor</div>
                </div>
                <div class="bg-white rounded-xl border border-indigo-200/80 p-4 shadow-sm">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Rata-Rata Skor PKL</div>
                    <div class="text-2xl font-black text-indigo-700 mt-1 font-mono">{{ $rataRataSkor ?: '-' }}</div>
                    <div class="text-[11px] text-gray-500 mt-0.5">Dari seluruh rapor yang sudah dinilai</div>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
                <form method="GET" action="{{ route('hubin.rapor-pkl.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1">Filter Kelas</label>
                        <select name="kelas" class="w-full rounded-md border-gray-300 text-xs font-semibold py-2">
                            <option value="">-- Semua Kelas XII --</option>
                            @foreach($kelasOptions as $kls)
                                <option value="{{ $kls }}" @selected(request('kelas') === $kls)>{{ $kls }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1">Filter Rombel PKL / Industri</label>
                        <select name="prakerin_rombel_id" class="w-full rounded-md border-gray-300 text-xs font-semibold py-2">
                            <option value="">-- Semua Rombel PKL --</option>
                            @foreach($rombelPklOptions as $rp)
                                <option value="{{ $rp->id }}" @selected(request('prakerin_rombel_id') == $rp->id)>
                                    {{ $rp->nama_rombel }} ({{ $rp->industri?->nama_industri ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1">Status Nilai</label>
                        <select name="status_nilai" class="w-full rounded-md border-gray-300 text-xs py-2">
                            <option value="all">Semua Status</option>
                            <option value="sudah" @selected(request('status_nilai') === 'sudah')>Sudah Dinilai</option>
                            <option value="belum" @selected(request('status_nilai') === 'belum')>Belum Dinilai</option>
                        </select>
                    </div>
                    <div class="lg:col-span-4 flex items-end gap-2">
                        <div class="flex-1">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1">Pencarian</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, NISN, atau tempat PKL..."
                                   class="w-full rounded-md border-gray-300 text-xs py-2 px-3">
                        </div>
                        <button type="submit" class="px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                            Filter
                        </button>
                        @if(request()->anyFilled(['kelas', 'prakerin_rombel_id', 'status_nilai', 'search']))
                            <a href="{{ route('hubin.rapor-pkl.index') }}" class="px-3 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Selection Bar Cetak Gabungan --}}
            <div x-show="selectedIds.length > 0" x-cloak
                 class="bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5 text-xs text-rose-900">
                    <span class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-md bg-rose-600 text-white font-black font-mono" x-text="selectedIds.length"></span>
                    <div>
                        <div class="font-bold">Siswa dipilih untuk cetak Rapor PKL gabungan</div>
                        <div class="text-[11px] text-rose-700">Pilihan tetap tersimpan saat Anda berpindah halaman atau mencari siswa lain.</div>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a :href="@js(route('hubin.rapor-pkl.bulk-pdf')) + '?siswa_ids=' + selectedIds.join(',')"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-5h12v9H6v-9z"/></svg>
                        <span>Preview PDF Terpilih</span>
                    </a>
                    <a :href="@js(route('hubin.rapor-pkl.bulk-pdf')) + '?download=1&siswa_ids=' + selectedIds.join(',')"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Download PDF Terpilih</span>
                    </a>
                    <button type="button" @click="clearAll()"
                            class="px-3 py-2 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold">
                        Bersihkan
                    </button>
                </div>
            </div>

            {{-- Table Siswa PKL --}}
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase tracking-wider font-bold">
                            <tr>
                                <th class="pl-5 pr-2 py-3.5 w-10">
                                    <input type="checkbox"
                                           :checked="allPageSelected"
                                           @change="togglePage($event.target.checked)"
                                           class="rounded border-gray-300 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                </th>
                                <th class="px-4 py-3.5">Peserta Didik</th>
                                <th class="px-4 py-3.5">Kelas</th>
                                <th class="px-4 py-3.5">Tempat PKL &amp; Pembimbing</th>
                                <th class="px-4 py-3.5 text-center">Rata-Rata Skor</th>
                                <th class="px-4 py-3.5 text-center">Status Rapor</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($students as $s)
                                @php
                                    $rapor = $s->prakerinRapor;
                                    $kelasLabel = $rapor?->kelas ?? $s->rombels->first()?->kelas?->nama_kelas ?? $s->dapodik?->rombel_saat_ini ?? '-';
                                    $tempatLabel = $rapor?->tempat_pkl ?? $s->penempatan?->industri?->nama_industri ?? null;
                                    $pembimbingLabel = $rapor?->nama_pembimbing
                                        ?? $s->penempatan?->rombelPkl?->pembimbingInternal?->nama
                                        ?? $s->penempatan?->guruPembimbing?->nama_lengkap
                                        ?? '-';
                                    $avg = $rapor?->average_score;
                                @endphp
                                <tr class="hover:bg-gray-50/80 transition-colors" :class="isSelected({{ $s->id }}) ? 'bg-rose-50/40' : ''">
                                    <td class="pl-5 pr-2 py-3.5">
                                        <input type="checkbox"
                                               :checked="isSelected({{ $s->id }})"
                                               @change="toggleOne({{ $s->id }}, $event.target.checked)"
                                               class="rounded border-gray-300 text-rose-600 focus:ring-rose-500 cursor-pointer">
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-gray-900 text-sm">{{ $s->nama_lengkap }}</div>
                                        <div class="text-[11px] font-mono text-gray-500 mt-0.5">
                                            NIS: {{ $s->nis }} &bull; NISN: {{ $rapor?->nisn ?? $s->dapodik?->nisn ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 font-mono font-bold text-[11px]">
                                            {{ $kelasLabel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if($tempatLabel)
                                            <div class="font-semibold text-gray-900">{{ $tempatLabel }}</div>
                                            <div class="text-[11px] text-gray-500">Pembimbing: {{ $pembimbingLabel }}</div>
                                        @else
                                            <span class="text-amber-600 italic text-[11px]">Belum dimapping ke Rombel PKL</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if($avg !== null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200 font-mono font-black text-xs">
                                                {{ $avg }}
                                            </span>
                                        @else
                                            <span class="text-gray-300 font-mono">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if($avg !== null)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                                                ● Siap Cetak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">
                                                ○ Belum Dinilai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="{{ route('hubin.rapor-pkl.edit', $s) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 text-xs font-semibold transition-colors">
                                                <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 13H9v-2.828l8.586-8.586z"/></svg>
                                                <span>Isi Rapor</span>
                                            </a>
                                            <a href="{{ route('hubin.rapor-pkl.pdf', $s) }}" target="_blank"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors"
                                               title="Preview PDF Rapor PKL A4">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-5h12v9H6v-9z"/></svg>
                                                <span>PDF</span>
                                            </a>
                                            <a href="{{ route('hubin.rapor-pkl.pdf', ['siswa' => $s->id, 'download' => 1]) }}"
                                               class="inline-flex items-center justify-center p-1.5 rounded-md bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 transition-colors"
                                               title="Download PDF Rapor PKL">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-14 text-center text-sm text-gray-400">
                                        Tidak ada peserta didik PKL yang sesuai dengan filter saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($students->hasPages())
                    <div class="px-5 py-4 border-t border-gray-100">
                        {{ $students->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function raporPklIndexApp(pageIds = []) {
            const storageKey = 'hubin_rapor_pkl_selected_ids';
            let saved = [];
            try {
                const raw = sessionStorage.getItem(storageKey);
                if (raw) {
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed)) saved = parsed.map(Number).filter(Boolean);
                }
            } catch (e) {}

            return {
                showGlobalConfig: false,
                pageIds: (pageIds || []).map(Number),
                selectedIds: saved,

                save() {
                    try { sessionStorage.setItem(storageKey, JSON.stringify(this.selectedIds)); } catch (e) {}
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
            };
        }
    </script>
</x-app-layout>
