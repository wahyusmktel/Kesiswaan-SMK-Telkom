<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Rekapitulasi Nilai UKK</h2>
    </x-slot>

    @php
        $canEditNilai = auth()->check()
            && auth()->user()->hasRole('Kaprodi')
            && request()->routeIs('kaprodi.ukk.rekap-nilai.*');
    @endphp

    <div class="py-6 w-full" @if($canEditNilai) x-data="rekapEditNilaiModal()" @endif>
        <div class="w-full px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="bg-gradient-to-r from-orange-500 to-amber-600 rounded-2xl p-6 mb-6 text-white shadow-xl flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-black">📊 Rekapitulasi Nilai UKK</h3>
                    <p class="text-orange-100 text-sm mt-1">Hasil penilaian UKK per siswa berdasarkan instrumen penilaian</p>
                </div>
                @if($canEditNilai)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/15 border border-white/25 text-xs font-bold text-white">
                    ✏️ Mode Kaprodi: Penyesuaian Nilai Aktif
                </span>
                @endif
            </div>

            {{-- Filter Card --}}
            <form method="GET" action="{{ request()->url() }}" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 mb-6">
                <div class="flex flex-wrap gap-4 items-end">
                    {{-- Pilih UKK --}}
                    <div class="flex-1 min-w-48">
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">Pilih UKK</label>
                        <select name="ujian_id" id="ujian_select"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-orange-400 focus:border-orange-400"
                            onchange="this.form.submit()">
                            <option value="">-- Pilih UKK --</option>
                            @foreach($ujians as $u)
                                <option value="{{ $u->id }}" {{ $selectedUjianId == $u->id ? 'selected' : '' }}>
                                    {{ $u->nama_ujian }}
                                    @if($u->tahunPelajaran) ({{ $u->tahunPelajaran->tahun }}) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Kelas/Rombel --}}
                    @if($ujian && $rombels->isNotEmpty())
                    <div class="flex-1 min-w-44">
                        <label class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1.5">Filter Kelas</label>
                        <select name="rombel_id"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-orange-400 focus:border-orange-400">
                            <option value="">Semua Kelas</option>
                            @foreach($rombels as $r)
                                <option value="{{ $r->id }}" {{ $selectedRombelId == $r->id ? 'selected' : '' }}>
                                    {{ $r->kelas->nama_kelas ?? ('Rombel ' . $r->id) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    {{-- Apply button --}}
                    <button type="submit"
                        class="px-5 py-2.5 bg-orange-500 hover:bg-orange-400 text-white font-bold rounded-xl text-sm transition-all shadow-sm">
                        Tampilkan
                    </button>

                    {{-- Export button --}}
                    @if($ujian && $rekap->isNotEmpty())
                    <a href="{{ request()->url() }}/export?{{ http_build_query(['ujian_id' => $selectedUjianId, 'rombel_id' => $selectedRombelId]) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-sm transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Export Excel
                    </a>
                    @endif
                </div>
            </form>

            @if(!$ujian)
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-16 text-center">
                    <p class="text-4xl mb-3">📋</p>
                    <p class="text-gray-500 font-semibold">Pilih UKK terlebih dahulu untuk melihat rekapitulasi.</p>
                </div>
            @elseif($rekap->isEmpty())
                <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-16 text-center">
                    <p class="text-4xl mb-3">🎓</p>
                    <p class="text-gray-500 font-semibold">Belum ada siswa yang terdaftar pada ujian ini.</p>
                </div>
            @else

            {{-- Stat Summary --}}
            @php
                $totalSiswa   = $rekap->count();
                $selesai      = $rekap->filter(fn($r) => $r['is_complete'])->count();
                $belumSelesai = $totalSiswa - $selesai;
                $nilaiRataAll = $rekap->filter(fn($r) => $r['nilai_akhir'] !== null)->avg('nilai_akhir');
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-5">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-gray-900">{{ $totalSiswa }}</p>
                    <p class="text-xs font-semibold text-gray-400 mt-0.5">Total Siswa</p>
                </div>
                <div class="bg-emerald-50 rounded-2xl border border-emerald-200 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-emerald-700">{{ $selesai }}</p>
                    <p class="text-xs font-semibold text-emerald-500 mt-0.5">Sudah Dinilai</p>
                </div>
                <div class="bg-orange-50 rounded-2xl border border-orange-200 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-orange-700">{{ $belumSelesai }}</p>
                    <p class="text-xs font-semibold text-orange-500 mt-0.5">Belum Selesai</p>
                </div>
                <div class="bg-violet-50 rounded-2xl border border-violet-200 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-violet-700">{{ $nilaiRataAll !== null ? number_format($nilaiRataAll, 1) : '—' }}</p>
                    <p class="text-xs font-semibold text-violet-500 mt-0.5">Rata-rata Nilai Akhir</p>
                </div>
            </div>

            {{-- Table --}}
            @php
                $instrumens = $ujian->instrumens;
                $hasMultiInstrumen = $instrumens->count() > 1;
            @endphp

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                    <div>
                        <h4 class="font-black text-gray-800">{{ $ujian->nama_ujian }}</h4>
                        <p class="text-xs text-gray-400 mt-0.5">
                            {{ $ujian->jurusan }}
                            @if($ujian->tahunPelajaran) &middot; {{ $ujian->tahunPelajaran->tahun }} @endif
                            @if($selectedRombelId)
                                &middot; Kelas: {{ $rombels->firstWhere('id', $selectedRombelId)?->kelas->nama_kelas ?? '-' }}
                            @endif
                        </p>
                    </div>
                    <span class="text-xs font-bold text-gray-400">{{ $totalSiswa }} siswa</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[640px]">
                        <thead>
                            {{-- Multi-row header if multiple instrumens --}}
                            @if($hasMultiInstrumen)
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-2.5 text-left text-xs font-black text-gray-500 uppercase tracking-wide" rowspan="2">No</th>
                                <th class="px-4 py-2.5 text-left text-xs font-black text-gray-500 uppercase tracking-wide" rowspan="2">NIS</th>
                                <th class="px-4 py-2.5 text-left text-xs font-black text-gray-500 uppercase tracking-wide" rowspan="2">Nama Siswa</th>
                                <th class="px-4 py-2.5 text-left text-xs font-black text-gray-500 uppercase tracking-wide" rowspan="2">Kelas</th>
                                @foreach($instrumens as $ins)
                                <th class="px-3 py-2.5 text-center text-xs font-black text-violet-600 uppercase tracking-wide border-l border-gray-200"
                                    colspan="3">
                                    {{ $ins->nama_instrumen }}
                                </th>
                                @endforeach
                                <th class="px-4 py-2.5 text-center text-xs font-black text-orange-600 uppercase tracking-wide border-l border-gray-200" rowspan="2">
                                    Nilai Akhir
                                </th>
                                @if($ujian->is_bilingual)
                                <th class="px-3 py-2.5 text-center text-xs font-black text-indigo-700 uppercase tracking-wide border-l border-gray-200" rowspan="2">
                                    🌐 Bilingual (EN)
                                </th>
                                @endif
                                <th class="px-4 py-2.5 text-center text-xs font-black text-gray-500 uppercase tracking-wide" rowspan="2">Status</th>
                                @if($canEditNilai)
                                <th class="px-4 py-2.5 text-center text-xs font-black text-gray-500 uppercase tracking-wide border-l border-gray-200" rowspan="2">Aksi</th>
                                @endif
                            </tr>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase">
                                @foreach($instrumens as $ins)
                                <th class="px-3 py-1.5 text-center border-l border-gray-200 text-blue-500">Skor P</th>
                                <th class="px-3 py-1.5 text-center text-emerald-600">Skor K</th>
                                <th class="px-3 py-1.5 text-center text-violet-600">Nilai</th>
                                @endforeach
                            </tr>
                            @else
                            {{-- Single instrumen: flat header --}}
                            <tr class="bg-gray-50 border-b border-gray-200">
                                <th class="px-4 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-wide">No</th>
                                <th class="px-4 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-wide">NIS</th>
                                <th class="px-4 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-wide">Nama Siswa</th>
                                <th class="px-4 py-3 text-left text-xs font-black text-gray-500 uppercase tracking-wide">Kelas</th>
                                <th class="px-4 py-3 text-center text-xs font-black text-blue-600 uppercase tracking-wide">Skor Pengetahuan</th>
                                <th class="px-4 py-3 text-center text-xs font-black text-emerald-600 uppercase tracking-wide">Skor Keterampilan</th>
                                <th class="px-4 py-3 text-center text-xs font-black text-orange-600 uppercase tracking-wide">Nilai Akhir</th>
                                @if($ujian->is_bilingual)
                                <th class="px-4 py-3 text-center text-xs font-black text-indigo-700 uppercase tracking-wide">🌐 Bilingual (EN)</th>
                                @endif
                                <th class="px-4 py-3 text-center text-xs font-black text-gray-500 uppercase tracking-wide">Status</th>
                                @if($canEditNilai)
                                <th class="px-4 py-3 text-center text-xs font-black text-gray-500 uppercase tracking-wide border-l border-gray-200">Aksi</th>
                                @endif
                            </tr>
                            @endif
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($rekap as $i => $row)
                            <tr class="hover:bg-orange-50/30 transition-colors {{ $row['is_complete'] ? '' : 'opacity-75' }}">
                                <td class="px-4 py-3 text-xs text-gray-400 font-semibold">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-600">{{ $row['siswa']->nis ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-black text-gray-900 text-sm">{{ $row['siswa']->nama_lengkap }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 bg-orange-50 text-orange-700 text-[10px] font-bold border border-orange-100 rounded-lg">
                                        {{ $row['rombel_label'] }}
                                    </span>
                                </td>

                                {{-- Instrumen scores --}}
                                @foreach($row['instrumen_scores'] as $score)
                                <td class="px-3 py-3 text-center border-l border-gray-100">
                                    @if($score['skor_p'] !== null)
                                        <span class="text-sm font-bold text-blue-700">{{ $score['skor_p'] }}</span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($score['skor_k'] !== null)
                                        <span class="text-sm font-bold text-emerald-700">{{ $score['skor_k'] }}</span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center">
                                    @if($score['nilai'] !== null)
                                        <span class="text-sm font-black text-violet-700">{{ $score['nilai'] }}</span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                @endforeach

                                {{-- Nilai akhir --}}
                                <td class="px-4 py-3 text-center border-l border-gray-100">
                                    @if($row['nilai_akhir'] !== null)
                                        @php
                                            $na = $row['nilai_akhir'];
                                            $naColor = $na >= 80 ? 'bg-emerald-100 text-emerald-800 border-emerald-200'
                                                     : ($na >= 65 ? 'bg-blue-100 text-blue-800 border-blue-200'
                                                     : 'bg-red-100 text-red-800 border-red-200');
                                        @endphp
                                        <span class="inline-block px-2.5 py-0.5 rounded-lg border font-black text-sm {{ $naColor }}">
                                            {{ $na }}
                                        </span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>

                                {{-- Bilingual --}}
                                @if($ujian->is_bilingual)
                                <td class="px-3 py-3 text-center border-l border-gray-100">
                                    @if(!empty($row['nilai_bilingual']?->kesimpulan))
                                        <span class="inline-block px-2.5 py-1 rounded-lg border font-bold text-xs bg-indigo-50 text-indigo-800 border-indigo-200">
                                            {{ $row['nilai_bilingual']->kesimpulan }}
                                        </span>
                                    @else
                                        <span class="text-gray-300 text-xs">—</span>
                                    @endif
                                </td>
                                @endif

                                {{-- Status --}}
                                <td class="px-4 py-3 text-center">
                                    @if($row['is_complete'])
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-black rounded-lg border border-emerald-200">✓ Selesai</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-orange-50 text-orange-600 text-[10px] font-black rounded-lg border border-orange-200">Belum</span>
                                    @endif
                                </td>

                                @if($canEditNilai)
                                <td class="px-4 py-3 text-center border-l border-gray-100">
                                    <button type="button"
                                        @click="openModal({{ $ujian->id }}, {{ $row['siswa']->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-xs transition-colors shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit Nilai
                                    </button>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>

                        {{-- Footer averages --}}
                        @php
                            $instrumenCount = $instrumens->count();
                            $colsBeforeScores = 4; // No, NIS, Nama, Kelas
                            $colsPerInstrumen = 3; // Skor P, Skor K, Nilai
                        @endphp
                        <tfoot>
                            <tr class="bg-orange-50 border-t-2 border-orange-200">
                                <td colspan="{{ $colsBeforeScores }}" class="px-4 py-3 text-xs font-black text-gray-600 text-right">
                                    Rata-rata Kelas:
                                </td>
                                @foreach($instrumens as $ins)
                                @php
                                    $idx = $loop->index;
                                    $avgSkorP = $rekap->filter(fn($r) => $r['instrumen_scores'][$idx]['skor_p'] !== null)
                                        ->avg(fn($r) => $r['instrumen_scores'][$idx]['skor_p']);
                                    $avgSkorK = $rekap->filter(fn($r) => $r['instrumen_scores'][$idx]['skor_k'] !== null)
                                        ->avg(fn($r) => $r['instrumen_scores'][$idx]['skor_k']);
                                    $avgNilai = $rekap->filter(fn($r) => $r['instrumen_scores'][$idx]['nilai'] !== null)
                                        ->avg(fn($r) => $r['instrumen_scores'][$idx]['nilai']);
                                @endphp
                                <td class="px-3 py-3 text-center border-l border-orange-200 text-xs font-black text-blue-700">
                                    {{ $avgSkorP !== null ? number_format($avgSkorP, 1) : '—' }}
                                </td>
                                <td class="px-3 py-3 text-center text-xs font-black text-emerald-700">
                                    {{ $avgSkorK !== null ? number_format($avgSkorK, 1) : '—' }}
                                </td>
                                <td class="px-3 py-3 text-center text-xs font-black text-violet-700">
                                    {{ $avgNilai !== null ? number_format($avgNilai, 1) : '—' }}
                                </td>
                                @endforeach
                                <td class="px-4 py-3 text-center border-l border-orange-200">
                                    <span class="text-sm font-black text-orange-700">
                                        {{ $nilaiRataAll !== null ? number_format($nilaiRataAll, 1) : '—' }}
                                    </span>
                                </td>
                                @if($ujian->is_bilingual)
                                <td class="border-l border-orange-200"></td>
                                @endif
                                <td class="px-4 py-3 text-center text-xs font-semibold text-gray-500">
                                    {{ $selesai }}/{{ $totalSiswa }}
                                </td>
                                @if($canEditNilai)
                                <td class="border-l border-orange-200"></td>
                                @endif
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @endif
        </div>

        @if($canEditNilai)
        {{-- Modal Edit Nilai UKK (Khusus Kaprodi) --}}
        <div x-show="isOpen" x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60 backdrop-blur-sm"
            @keydown.escape.window="closeModal()">
            <div @click.away="closeModal()"
                class="bg-white rounded-3xl shadow-2xl border border-gray-200 w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">

                {{-- Modal Header --}}
                <div class="px-6 py-5 bg-gradient-to-r from-orange-500 to-amber-600 text-white flex items-start justify-between gap-4 shrink-0">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-white/20 text-[10px] font-black uppercase tracking-wider mb-1">
                            Penyesuaian Nilai UKK · Kaprodi
                        </span>
                        <h3 class="text-lg font-black leading-tight" x-text="siswa?.nama_lengkap || 'Memuat data...'"></h3>
                        <p class="text-xs text-orange-100 mt-0.5" x-show="siswa">
                            NIS: <span class="font-mono" x-text="siswa?.nis"></span>
                            &middot; Kelas: <span class="font-bold" x-text="siswa?.rombel_label"></span>
                            &middot; <span x-text="ujian?.nama_ujian"></span>
                        </p>
                    </div>
                    <button type="button" @click="closeModal()" class="p-2 rounded-xl bg-white/15 hover:bg-white/25 text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Loading State --}}
                <div x-show="loading" class="p-16 text-center">
                    <svg class="animate-spin h-10 w-10 text-orange-500 mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <p class="text-sm font-bold text-gray-500">Memuat rincian nilai siswa...</p>
                </div>

                {{-- Body --}}
                <div x-show="!loading && siswa" class="flex-1 overflow-y-auto flex flex-col">
                    {{-- Live Score Summary Bar --}}
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <div class="px-3.5 py-2 rounded-xl bg-blue-50 border border-blue-200 text-center min-w-[110px]">
                                <p class="text-[10px] font-bold uppercase text-blue-500">Skor Pengetahuan</p>
                                <p class="text-base font-black text-blue-700" x-text="liveSummary().skorP !== null ? liveSummary().skorP : '—'"></p>
                            </div>
                            <div class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-center min-w-[110px]">
                                <p class="text-[10px] font-bold uppercase text-emerald-600">Skor Keterampilan</p>
                                <p class="text-base font-black text-emerald-700" x-text="liveSummary().skorK !== null ? liveSummary().skorK : '—'"></p>
                            </div>
                            <div class="px-4 py-2 rounded-xl bg-orange-500 text-white text-center min-w-[110px] shadow-sm">
                                <p class="text-[10px] font-bold uppercase text-orange-100">Nilai Akhir</p>
                                <p class="text-base font-black" x-text="liveSummary().nilaiAkhir !== null ? liveSummary().nilaiAkhir : '—'"></p>
                            </div>
                        </div>

                        {{-- Tabs --}}
                        <div class="flex items-center gap-1.5 bg-white p-1 rounded-xl border border-gray-200">
                            <button type="button" @click="activeTab = 'pengetahuan'"
                                :class="activeTab === 'pengetahuan' ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-black transition-all">
                                📝 Pengetahuan
                            </button>
                            <button type="button" @click="activeTab = 'keterampilan'"
                                :class="activeTab === 'keterampilan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-black transition-all">
                                ⚙️ Keterampilan
                            </button>
                            <template x-if="ujian?.is_bilingual">
                                <button type="button" @click="activeTab = 'bilingual'"
                                    :class="activeTab === 'bilingual' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100'"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-black transition-all">
                                    🌐 Bilingual
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Tab Panels --}}
                    <div class="p-6 space-y-6">

                        {{-- TAB: PENGETAHUAN --}}
                        <div x-show="activeTab === 'pengetahuan'" class="space-y-5">
                            <template x-for="ins in instrumens" :key="'p-' + ins.id">
                                <div class="border border-gray-200 rounded-2xl overflow-hidden">
                                    <div class="px-4 py-3 bg-blue-50/70 border-b border-gray-200 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <h4 class="font-black text-sm text-gray-900" x-text="ins.nama_instrumen"></h4>
                                            <p class="text-[11px] text-gray-500">Bobot Pengetahuan: <span class="font-bold" x-text="ins.bobot_pengetahuan + '%'"></span> &middot; <span x-text="ins.soals.length + ' butir soal'"></span></p>
                                        </div>
                                        <div class="flex items-center gap-1.5" x-show="ins.soals.length > 0">
                                            <button type="button" @click="setAllPengetahuan(ins, 1)"
                                                class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 text-[11px] font-bold transition-colors">
                                                ✓ Benar Semua
                                            </button>
                                            <button type="button" @click="setAllPengetahuan(ins, 0)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-[11px] font-bold transition-colors">
                                                ✗ Salah Semua
                                            </button>
                                        </div>
                                    </div>

                                    <div x-show="ins.soals.length === 0" class="p-6 text-center text-xs text-gray-400">
                                        Tidak ada soal pengetahuan pada instrumen ini.
                                    </div>

                                    <div class="divide-y divide-gray-100" x-show="ins.soals.length > 0">
                                        <template x-for="(soal, sIdx) in ins.soals" :key="soal.id">
                                            <div class="p-4 space-y-2.5 hover:bg-gray-50/60 transition-colors">
                                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                                    <div class="flex-1 space-y-1">
                                                        <div class="flex items-center gap-2 flex-wrap">
                                                            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-[10px] font-black" x-text="'Soal #' + (sIdx + 1)"></span>
                                                            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold uppercase" x-text="soal.jenis_soal"></span>
                                                            <template x-if="soal.penguji_name">
                                                                <span class="text-[10px] text-gray-400" x-text="'Dinilai oleh: ' + soal.penguji_name"></span>
                                                            </template>
                                                        </div>
                                                        <p class="text-sm font-semibold text-gray-800 whitespace-pre-line" x-text="soal.pertanyaan"></p>
                                                        <template x-if="soal.jawaban_siswa">
                                                            <div class="mt-1.5 p-2.5 rounded-xl bg-amber-50/70 border border-amber-100 text-xs text-gray-700">
                                                                <span class="font-bold text-amber-800">Jawaban Siswa:</span>
                                                                <span x-text="soal.jawaban_siswa"></span>
                                                            </div>
                                                        </template>
                                                    </div>

                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        <button type="button" @click="pengetahuan[soal.id] = 1"
                                                            :class="pengetahuan[soal.id] === 1 ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-emerald-50'"
                                                            class="px-3 py-1.5 rounded-xl border text-xs font-black transition-all">
                                                            ✓ Benar (1)
                                                        </button>
                                                        <button type="button" @click="pengetahuan[soal.id] = 0"
                                                            :class="pengetahuan[soal.id] === 0 ? 'bg-rose-600 text-white border-rose-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:bg-rose-50'"
                                                            class="px-3 py-1.5 rounded-xl border text-xs font-black transition-all">
                                                            ✗ Salah (0)
                                                        </button>
                                                        <button type="button" @click="pengetahuan[soal.id] = null"
                                                            :class="pengetahuan[soal.id] === null || pengetahuan[soal.id] === undefined ? 'bg-gray-700 text-white border-gray-700' : 'bg-white text-gray-400 border-gray-200 hover:bg-gray-100'"
                                                            class="px-2.5 py-1.5 rounded-xl border text-xs font-bold transition-all" title="Kosongkan nilai">
                                                            —
                                                        </button>
                                                    </div>
                                                </div>

                                                <div>
                                                    <input type="text" x-model="catatanPengetahuan[soal.id]"
                                                        placeholder="Catatan penguji / keterangan penyesuaian (opsional)..."
                                                        class="w-full px-3 py-1.5 rounded-xl border-gray-200 bg-gray-50 text-xs focus:ring-blue-400 focus:border-blue-400">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- TAB: KETERAMPILAN --}}
                        <div x-show="activeTab === 'keterampilan'" class="space-y-5">
                            <template x-for="ins in instrumens" :key="'k-' + ins.id">
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-black text-sm text-gray-900" x-text="ins.nama_instrumen"></h4>
                                        <span class="text-xs font-bold text-emerald-700" x-text="'Bobot Keterampilan: ' + (100 - ins.bobot_pengetahuan) + '%'"></span>
                                    </div>

                                    <div x-show="ins.kategoris.length === 0" class="p-6 border border-gray-200 rounded-2xl text-center text-xs text-gray-400">
                                        Tidak ada indikator keterampilan pada instrumen ini.
                                    </div>

                                    <template x-for="kat in ins.kategoris" :key="kat.id">
                                        <div class="border border-gray-200 rounded-2xl overflow-hidden">
                                            <div class="px-4 py-3 bg-emerald-50/70 border-b border-gray-200 flex flex-wrap items-center justify-between gap-2">
                                                <div>
                                                    <h5 class="font-black text-xs text-gray-900 uppercase tracking-wide" x-text="kat.nama_kategori"></h5>
                                                    <p class="text-[11px] text-emerald-700 font-bold" x-text="'Bobot Kategori: ' + kat.bobot + '%'"></p>
                                                </div>
                                                <div class="flex items-center gap-1" x-show="kat.indikators.length > 0">
                                                    <span class="text-[10px] font-bold text-gray-400 mr-1">Set Semua:</span>
                                                    <template x-for="preset in [0, 1, 2, 3]" :key="preset">
                                                        <button type="button" @click="setKategoriKeterampilan(kat, preset)"
                                                            class="w-7 h-7 rounded-lg bg-white hover:bg-emerald-100 border border-gray-200 text-xs font-black text-gray-700 transition-colors"
                                                            x-text="preset"></button>
                                                    </template>
                                                </div>
                                            </div>

                                            <div class="divide-y divide-gray-100">
                                                <template x-for="(ind, iIdx) in kat.indikators" :key="ind.id">
                                                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-gray-50/60 transition-colors">
                                                        <div class="flex-1">
                                                            <div class="flex items-center gap-2">
                                                                <span class="text-[11px] font-black text-gray-400" x-text="(iIdx + 1) + '.'"></span>
                                                                <p class="text-sm font-semibold text-gray-800" x-text="ind.nama_indikator"></p>
                                                            </div>
                                                            <template x-if="ind.penguji_name">
                                                                <p class="text-[10px] text-gray-400 mt-0.5 ml-5" x-text="'Dinilai oleh: ' + ind.penguji_name"></p>
                                                            </template>
                                                        </div>

                                                        <div class="flex items-center gap-1.5 shrink-0">
                                                            <template x-for="skorOpt in [
                                                                { val: 0, label: '0', title: 'Tidak Kompeten' },
                                                                { val: 1, label: '1', title: 'Cukup' },
                                                                { val: 2, label: '2', title: 'Baik' },
                                                                { val: 3, label: '3', title: 'Sangat Baik' }
                                                            ]" :key="skorOpt.val">
                                                                <button type="button"
                                                                    @click="keterampilan[ind.id] = skorOpt.val"
                                                                    :title="skorOpt.title"
                                                                    :class="keterampilan[ind.id] === skorOpt.val
                                                                        ? (skorOpt.val === 3 ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm'
                                                                            : (skorOpt.val === 2 ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                                                                            : (skorOpt.val === 1 ? 'bg-amber-500 text-white border-amber-500 shadow-sm'
                                                                            : 'bg-rose-600 text-white border-rose-600 shadow-sm')))
                                                                        : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-100'"
                                                                    class="w-10 h-9 rounded-xl border text-xs font-black transition-all"
                                                                    x-text="skorOpt.label"></button>
                                                            </template>
                                                            <button type="button" @click="keterampilan[ind.id] = null"
                                                                :class="keterampilan[ind.id] === null || keterampilan[ind.id] === undefined ? 'bg-gray-700 text-white border-gray-700' : 'bg-white text-gray-400 border-gray-200 hover:bg-gray-100'"
                                                                class="w-9 h-9 rounded-xl border text-xs font-bold transition-all" title="Kosongkan nilai">
                                                                —
                                                            </button>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        {{-- TAB: BILINGUAL (IF EXAM IS BILINGUAL) --}}
                        <div x-show="activeTab === 'bilingual' && ujian?.is_bilingual" class="space-y-4">
                            <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs text-indigo-800">
                                <strong>Info Perhitungan Bilingual:</strong> Pada ujian bilingual, Skor Pengetahuan dihitung dari <strong>50% Konten Soal + 50% Rata-rata Kecakapan Bilingual</strong>.
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <template x-for="field in [
                                    { key: 'fluency', label: '1. Kelancaran (Fluency)' },
                                    { key: 'pronunciation', label: '2. Pelafalan (Pronunciation)' },
                                    { key: 'vocabulary', label: '3. Kosakata (Vocabulary)' },
                                    { key: 'comprehension', label: '4. Pemahaman (Comprehension)' }
                                ]" :key="field.key">
                                    <div class="p-4 rounded-2xl border border-gray-200 bg-white space-y-2">
                                        <label class="block text-xs font-black text-gray-700" x-text="field.label"></label>
                                        <select x-model="bilingual[field.key]"
                                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-400 focus:border-indigo-400">
                                            <option value="">-- Belum Dinilai --</option>
                                            <option value="sangat_baik">Sangat Baik (4)</option>
                                            <option value="baik">Baik (3)</option>
                                            <option value="cukup">Cukup (2)</option>
                                            <option value="kurang">Kurang (1)</option>
                                        </select>
                                    </div>
                                </template>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-black text-gray-700 mb-1.5">Kesimpulan Bilingual</label>
                                    <select x-model="bilingual.kesimpulan"
                                        class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-400 focus:border-indigo-400">
                                        <option value="">-- Pilih Kesimpulan --</option>
                                        <option value="Sangat Fasih">Sangat Fasih</option>
                                        <option value="Fasih & Kompeten">Fasih &amp; Kompeten</option>
                                        <option value="Cukup Lancar">Cukup Lancar</option>
                                        <option value="Perlu Pendalaman">Perlu Pendalaman</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-gray-700 mb-1.5">Catatan Bilingual</label>
                                    <input type="text" x-model="bilingual.catatan" placeholder="Catatan penguji bilingual..."
                                        class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-400 focus:border-indigo-400">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex items-center justify-between gap-3 shrink-0">
                    <p class="text-[11px] text-gray-400 hidden sm:block">Perubahan nilai langsung mempengaruhi rekap, rata-rata kelas, &amp; export Excel.</p>
                    <div class="flex items-center gap-3 ml-auto">
                        <button type="button" @click="closeModal()"
                            class="px-5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-100 text-gray-700 font-bold text-xs transition-colors">
                            Batal
                        </button>
                        <button type="button" @click="saveChanges()" :disabled="saving || loading"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white font-black text-xs transition-all shadow-sm disabled:opacity-50">
                            <svg x-show="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span x-text="saving ? 'Menyimpan...' : 'Simpan Perubahan'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    @if($canEditNilai)
    @push('scripts')
    <script>
        function rekapEditNilaiModal() {
            return {
                isOpen: false,
                loading: false,
                saving: false,
                activeTab: 'pengetahuan',
                ujianId: null,
                siswaId: null,
                ujian: null,
                siswa: null,
                instrumens: [],
                pengetahuan: {},
                catatanPengetahuan: {},
                keterampilan: {},
                bilingual: {
                    fluency: '',
                    pronunciation: '',
                    vocabulary: '',
                    comprehension: '',
                    kesimpulan: '',
                    catatan: ''
                },

                async openModal(ujianId, siswaId) {
                    this.isOpen = true;
                    this.loading = true;
                    this.activeTab = 'pengetahuan';
                    this.ujianId = ujianId;
                    this.siswaId = siswaId;
                    this.siswa = null;

                    try {
                        const res = await fetch(`/kaprodi/ukk/rekap-nilai/${ujianId}/${siswaId}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) throw new Error('Gagal memuat data nilai siswa.');
                        const data = await res.json();

                        this.ujian = data.ujian;
                        this.siswa = data.siswa;
                        this.instrumens = data.instrumens || [];

                        const pMap = {};
                        const cMap = {};
                        const kMap = {};

                        this.instrumens.forEach(ins => {
                            (ins.soals || []).forEach(s => {
                                pMap[s.id] = (s.nilai === null || s.nilai === undefined) ? null : Number(s.nilai);
                                cMap[s.id] = s.catatan_penguji || '';
                            });
                            (ins.kategoris || []).forEach(kat => {
                                (kat.indikators || []).forEach(ind => {
                                    kMap[ind.id] = (ind.nilai === null || ind.nilai === undefined) ? null : Number(ind.nilai);
                                });
                            });
                        });

                        this.pengetahuan = pMap;
                        this.catatanPengetahuan = cMap;
                        this.keterampilan = kMap;
                        this.bilingual = data.bilingual || {
                            fluency: '', pronunciation: '', vocabulary: '', comprehension: '', kesimpulan: '', catatan: ''
                        };
                    } catch (err) {
                        this.closeModal();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
                        } else {
                            alert(err.message);
                        }
                    } finally {
                        this.loading = false;
                    }
                },

                closeModal() {
                    if (this.saving) return;
                    this.isOpen = false;
                },

                setAllPengetahuan(ins, val) {
                    (ins.soals || []).forEach(s => {
                        this.pengetahuan[s.id] = val;
                    });
                },

                setKategoriKeterampilan(kat, val) {
                    (kat.indikators || []).forEach(ind => {
                        this.keterampilan[ind.id] = val;
                    });
                },

                bilingualAvgScore() {
                    const map = { kurang: 1, cukup: 2, baik: 3, sangat_baik: 4 };
                    const vals = ['fluency', 'pronunciation', 'vocabulary', 'comprehension']
                        .map(k => map[(this.bilingual[k] || '').toLowerCase()])
                        .filter(v => v !== undefined);
                    if (vals.length === 0) return null;
                    return vals.reduce((a, b) => a + b, 0) / vals.length;
                },

                liveSummary() {
                    if (!this.instrumens || this.instrumens.length === 0) {
                        return { skorP: null, skorK: null, nilaiAkhir: null };
                    }

                    const insP = [];
                    const insK = [];
                    const insFinal = [];
                    const bilAvg = this.bilingualAvgScore();

                    this.instrumens.forEach(ins => {
                        const soals = ins.soals || [];
                        let skorP = null;
                        if (soals.length > 0) {
                            const benar = soals.filter(s => this.pengetahuan[s.id] === 1).length;
                            const skorPKonten = Math.round((benar / soals.length) * 1000) / 10;
                            skorP = skorPKonten;
                            if (this.ujian?.is_bilingual && bilAvg !== null) {
                                const skorPKecakapan = Math.round((bilAvg / 4) * 1000) / 10;
                                skorP = Math.round(((skorPKonten * 0.5) + (skorPKecakapan * 0.5)) * 10) / 10;
                            }
                            insP.push(skorP);
                        }

                        const kategoris = ins.kategoris || [];
                        const totalInd = kategoris.reduce((acc, k) => acc + (k.indikators?.length || 0), 0);
                        let skorK = null;
                        if (totalInd > 0) {
                            let kScore = 0;
                            kategoris.forEach(kat => {
                                const inds = kat.indikators || [];
                                if (inds.length === 0) return;
                                const sum = inds.reduce((acc, ind) => acc + (Number(this.keterampilan[ind.id]) || 0), 0);
                                const avg = sum / inds.length;
                                kScore += (avg / 3) * 100 * (Number(kat.bobot) / 100);
                            });
                            skorK = Math.round(kScore * 10) / 10;
                            insK.push(skorK);
                        }

                        const bp = Number(ins.bobot_pengetahuan) / 100;
                        let nilaiIns = null;
                        if (soals.length > 0 && totalInd > 0) {
                            nilaiIns = Math.round(((skorP ?? 0) * bp + (skorK ?? 0) * (1 - bp)) * 10) / 10;
                        } else if (soals.length > 0) {
                            nilaiIns = skorP;
                        } else if (totalInd > 0) {
                            nilaiIns = skorK;
                        }
                        if (nilaiIns !== null) insFinal.push(nilaiIns);
                    });

                    const avg = arr => arr.length ? Math.round((arr.reduce((a, b) => a + b, 0) / arr.length) * 10) / 10 : null;
                    return {
                        skorP: avg(insP),
                        skorK: avg(insK),
                        nilaiAkhir: avg(insFinal)
                    };
                },

                async saveChanges() {
                    this.saving = true;
                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const payload = {
                            pengetahuan: this.pengetahuan,
                            catatan_pengetahuan: this.catatanPengetahuan,
                            keterampilan: this.keterampilan,
                        };
                        if (this.ujian?.is_bilingual) {
                            payload.bilingual = this.bilingual;
                        }

                        const res = await fetch(`/kaprodi/ukk/rekap-nilai/${this.ujianId}/${this.siswaId}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify(payload)
                        });

                        const data = await res.json();
                        if (!res.ok) {
                            throw new Error(data.message || 'Gagal menyimpan perubahan nilai.');
                        }

                        this.isOpen = false;
                        if (typeof Swal !== 'undefined') {
                            await Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message,
                                timer: 1100,
                                showConfirmButton: false
                            });
                        }
                        window.location.reload();
                    } catch (err) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: err.message });
                        } else {
                            alert(err.message);
                        }
                    } finally {
                        this.saving = false;
                    }
                }
            };
        }
    </script>
    @endpush
    @endif
</x-app-layout>
