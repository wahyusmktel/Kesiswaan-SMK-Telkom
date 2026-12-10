<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-lg text-gray-800 leading-tight">Monitoring Pilketos &amp; Broadcast Kelas Binaan</h2>
            <p class="text-xs text-gray-500">Pantau partisipasi pemilihan siswa perwalian, salin pesan broadcast WA, dan unduh PDF daftar belum memilih</p>
        </div>
    </x-slot>

    <div class="py-6 w-full" x-data="waliPilketosApp(@js($waMessage), @js($onlineUrl), @js($onlineCode))">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if(!$periode)
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center space-y-2 shadow-sm">
                    <div class="text-base font-bold text-gray-800">Belum Ada Periode Pilketos Aktif</div>
                    <p class="text-xs text-gray-500">Data monitoring pemilihan akan muncul otomatis ketika Panitia OSIS mengaktifkan periode pemilihan.</p>
                </div>
            @elseif($rombels->isEmpty())
                <div class="bg-white rounded-xl border border-gray-200 p-8 text-center space-y-2 shadow-sm">
                    <div class="text-base font-bold text-gray-800">Kelas Perwalian Belum Terdaftar</div>
                    <p class="text-xs text-gray-500">Akun Anda belum terhubung ke rombel pada Tahun Pelajaran aktif saat ini. Hubungi Operator/Kurikulum jika diperlukan.</p>
                </div>
            @else
                <!-- Action Toolbar -->
                <div class="bg-white rounded-xl border border-gray-200/80 px-4 py-3 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($rombels->count() > 1)
                            <form method="GET" action="{{ route('wali-kelas.pilketos.index') }}">
                                <select name="rombel_id" onchange="this.form.submit()"
                                        class="rounded-md border-gray-300 text-xs font-bold text-gray-800 py-1.5 pl-3 pr-8 focus:border-rose-500 focus:ring-rose-500">
                                    @foreach($rombels as $r)
                                        <option value="{{ $r->id }}" {{ $selectedRombel?->id === $r->id ? 'selected' : '' }}>
                                            Kelas {{ $r->kelas?->nama_kelas ?? ('Rombel #' . $r->id) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-900 text-white text-xs font-bold">
                                Kelas {{ $kelasNama }}
                            </span>
                        @endif

                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-rose-50 text-rose-700 border border-rose-200/70 text-[11px] font-bold">
                            {{ $periode->nama_periode }}
                        </span>

                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold {{ $onlineOpen ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                            <span>{{ $onlineOpen ? '● Bilik Online DIBUKA' : '○ Bilik Online DITUTUP' }}</span>
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button"
                                @click="copyWa()"
                                @if($belumCount === 0) disabled @endif
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-xs font-semibold shadow-sm transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                            <span x-text="copiedWa ? 'Pesan WA Tersalin!' : 'Salin Pesan Grup WA'"></span>
                        </button>

                        <a href="{{ route('wali-kelas.pilketos.unvoted-pdf', ['rombel_id' => $selectedRombel?->id]) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Download PDF Belum Memilih</span>
                        </a>

                        <a href="{{ route('public.osis.live-count') }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>Live Count</span>
                        </a>
                    </div>
                </div>

                <!-- KPI Summary -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Siswa (DPT)</div>
                        <div class="text-2xl font-black text-gray-900 mt-1 font-mono">{{ number_format($totalSiswa) }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Terdaftar di Kelas {{ $kelasNama }}</div>
                    </div>
                    <div class="bg-white rounded-xl border border-emerald-200/80 p-4 shadow-sm">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Sudah Memilih</div>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-black text-emerald-700 font-mono">{{ number_format($sudahCount) }}</span>
                            <span class="text-xs font-bold text-emerald-600">({{ $turnout }}%)</span>
                        </div>
                        <div class="w-full h-1.5 bg-emerald-100 rounded-full mt-2 overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, $turnout) }}%"></div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl border border-rose-200/80 p-4 shadow-sm">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Belum Memilih</div>
                        <div class="text-2xl font-black text-rose-700 mt-1 font-mono">{{ number_format($belumCount) }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Perlu diingatkan via grup WA</div>
                    </div>
                    <div class="bg-white rounded-xl border border-indigo-200/80 p-4 shadow-sm">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Via Bilik Online</div>
                        <div class="text-2xl font-black text-indigo-700 mt-1 font-mono">{{ number_format($onlineCount) }}</div>
                        <div class="text-[11px] text-gray-500 mt-0.5">Memilih mandiri dari rumah</div>
                    </div>
                </div>

                <!-- Panel Broadcast WA & Info Akses Bilik Online -->
                <div class="bg-white rounded-xl border border-gray-200/80 p-5 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-black text-gray-900">Broadcast Grup WA &amp; Akses Bilik Online — Kelas {{ $kelasNama }}</h3>
                            <p class="text-xs text-gray-500">Salin pesan siap pakai atau unduh file PDF daftar siswa belum memilih (sudah disertai NIS &amp; Kode Akses).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                        <div class="lg:col-span-5 space-y-3">
                            <div class="bg-gray-50 rounded-md p-3.5 border border-gray-200 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Link Voting Online</div>
                                    <div class="text-xs font-mono text-gray-700 truncate">{{ $onlineUrl }}</div>
                                </div>
                                <button type="button" @click="copyLink()"
                                        class="px-3 py-1.5 rounded-md bg-white border border-gray-300 hover:bg-gray-100 text-[11px] font-semibold text-gray-700 shrink-0 transition-colors"
                                        x-text="copiedLink ? 'Tersalin!' : 'Salin Link'">
                                </button>
                            </div>

                            <div class="bg-amber-50 rounded-md p-3.5 border border-amber-200 flex items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Kode Akses Bilik Online</div>
                                    <div class="text-lg font-black font-mono tracking-widest text-amber-900">{{ $onlineCode }}</div>
                                </div>
                                <button type="button" @click="copyCode()"
                                        class="px-3 py-1.5 rounded-md bg-white border border-amber-300 hover:bg-amber-100 text-[11px] font-semibold text-amber-800 shrink-0 transition-colors"
                                        x-text="copiedCode ? 'Tersalin!' : 'Salin Kode'">
                                </button>
                            </div>

                            <div class="space-y-2 pt-1">
                                <button type="button"
                                        @click="copyWa()"
                                        @if($belumCount === 0) disabled @endif
                                        class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-md bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-xs font-semibold shadow-sm transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                    <span x-text="copiedWa ? 'Pesan WA Tersalin!' : 'Salin Pesan Grup WA (Lengkap Daftar NIS)'"></span>
                                </button>

                                <a href="{{ route('wali-kelas.pilketos.unvoted-pdf', ['rombel_id' => $selectedRombel?->id]) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-md bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Download PDF Daftar Belum Memilih (Siap Broadcast)</span>
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-7">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                                Pratinjau Pesan Broadcast Grup WA
                            </div>
                            @if($belumCount === 0)
                                <div class="rounded-md border border-emerald-200 bg-emerald-50 p-6 text-center space-y-1">
                                    <div class="text-sm font-black text-emerald-800">Seluruh siswa Kelas {{ $kelasNama }} sudah memilih (100%)!</div>
                                    <p class="text-xs text-emerald-700">Terima kasih atas koordinasinya. Tidak ada siswa yang tersisa untuk diingatkan.</p>
                                </div>
                            @else
                                <pre class="rounded-md border border-gray-200 bg-slate-900 text-slate-100 p-4 text-[11px] leading-relaxed font-mono whitespace-pre-wrap max-h-72 overflow-y-auto">{{ $waMessage }}</pre>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tabel Monitoring Siswa Kelas Binaan -->
                <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-black text-gray-900">Daftar Siswa Kelas {{ $kelasNama }}</h3>
                            <p class="text-xs text-gray-500">Siswa yang belum memilih ditampilkan paling atas untuk memudahkan tindak lanjut.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex rounded-md border border-gray-200 bg-gray-50 p-0.5 text-xs font-semibold">
                                <button type="button" @click="filterStatus = 'all'"
                                        :class="filterStatus === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                                        class="px-2.5 py-1 rounded transition">Semua ({{ $totalSiswa }})</button>
                                <button type="button" @click="filterStatus = 'belum'"
                                        :class="filterStatus === 'belum' ? 'bg-rose-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                                        class="px-2.5 py-1 rounded transition">Belum ({{ $belumCount }})</button>
                                <button type="button" @click="filterStatus = 'sudah'"
                                        :class="filterStatus === 'sudah' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                                        class="px-2.5 py-1 rounded transition">Sudah ({{ $sudahCount }})</button>
                            </div>

                            <input type="text" x-model="searchQuery" placeholder="Cari nama atau NIS..."
                                   class="rounded-md border-gray-300 text-xs px-3 py-1.5 focus:border-rose-500 focus:ring-rose-500">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase tracking-wider font-bold">
                                <tr>
                                    <th class="px-5 py-3 w-12">No</th>
                                    <th class="px-5 py-3">NIS</th>
                                    <th class="px-5 py-3">Nama Lengkap Siswa</th>
                                    <th class="px-5 py-3 text-center">L/P</th>
                                    <th class="px-5 py-3">Status Memilih</th>
                                    <th class="px-5 py-3">Waktu &amp; Bilik</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($voters as $idx => $v)
                                    @php
                                        $isSudah = $v->status_memilih === 'sudah_memilih';
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition-colors"
                                        x-show="matchesRow({{ $isSudah ? 'true' : 'false' }}, @js(strtolower($v->nama_pemilih . ' ' . $v->nis)))">
                                        <td class="px-5 py-3 font-mono text-gray-400">{{ $idx + 1 }}</td>
                                        <td class="px-5 py-3 font-mono font-bold text-gray-800">{{ $v->nis }}</td>
                                        <td class="px-5 py-3 font-semibold text-gray-900">{{ $v->nama_pemilih }}</td>
                                        <td class="px-5 py-3 text-center text-gray-600">{{ $v->jenis_kelamin ?: '-' }}</td>
                                        <td class="px-5 py-3">
                                            @if($isSudah)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Sudah Memilih
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Belum Memilih
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3 font-mono text-[11px] text-gray-500">
                                            @if($isSudah)
                                                <div>{{ $v->waktu_memilih?->format('d M Y, H:i') ?? '-' }} WIB</div>
                                                <div class="text-rose-600 font-bold">{{ $v->bilik_id ?: 'Bilik Fisik' }}</div>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                                            Belum ada data siswa kelas {{ $kelasNama }} yang digenerate ke dalam DPT Pilketos.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function waliPilketosApp(waMessage, onlineUrl, onlineCode) {
            return {
                waMessage: waMessage || '',
                onlineUrl: onlineUrl || '',
                onlineCode: onlineCode || '',
                copiedWa: false,
                copiedLink: false,
                copiedCode: false,
                filterStatus: 'all',
                searchQuery: '',

                copyWa() {
                    if (!this.waMessage) return;
                    navigator.clipboard.writeText(this.waMessage).then(() => {
                        this.copiedWa = true;
                        setTimeout(() => { this.copiedWa = false; }, 2000);
                    });
                },
                copyLink() {
                    navigator.clipboard.writeText(this.onlineUrl).then(() => {
                        this.copiedLink = true;
                        setTimeout(() => { this.copiedLink = false; }, 1800);
                    });
                },
                copyCode() {
                    navigator.clipboard.writeText(this.onlineCode).then(() => {
                        this.copiedCode = true;
                        setTimeout(() => { this.copiedCode = false; }, 1800);
                    });
                },
                matchesRow(isSudah, haystack) {
                    if (this.filterStatus === 'belum' && isSudah) return false;
                    if (this.filterStatus === 'sudah' && !isSudah) return false;
                    const q = (this.searchQuery || '').trim().toLowerCase();
                    if (q && !haystack.includes(q)) return false;
                    return true;
                }
            };
        }
    </script>
</x-app-layout>
