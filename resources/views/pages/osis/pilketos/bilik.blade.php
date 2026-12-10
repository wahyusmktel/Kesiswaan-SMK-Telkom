<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Manajemen Bilik Suara &amp; Akses PC</h2>
    </x-slot>

    <div class="py-6 w-full" x-data="{ copiedId: null }">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="flex items-center justify-between p-4 text-sm font-bold text-emerald-800 bg-emerald-50 rounded-2xl border border-emerald-200 shadow-sm">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 text-sm font-semibold text-red-800 bg-red-50 rounded-2xl border border-red-200 shadow-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Header Banner --}}
            <div class="bg-gradient-to-r from-slate-900 via-rose-950 to-slate-900 rounded-3xl p-6 sm:p-7 text-white shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold uppercase tracking-wider text-rose-300">
                        🔒 Keamanan Bilik Suara Pilketos
                    </span>
                    <h3 class="text-2xl font-black tracking-tight">Registrasi &amp; Kunci Perangkat Bilik</h3>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                        Setiap PC pemilihan wajib memasukkan <strong>Kode Registrasi Bilik</strong> saat pertama kali membuka <code class="px-1.5 py-0.5 rounded bg-white/10 text-rose-300">/osis/bilik-suara</code>.
                        Setelah tervalidasi, PC otomatis terkunci sebagai <strong>Bilik 1, 2, 3, ...</strong> dan masuk ke mode <strong>Fullscreen</strong>.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('pilketos.booth') }}" target="_blank"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-xs shadow-lg shadow-rose-600/30 transition">
                        Buka Halaman Bilik Suara ↗
                    </a>
                </div>
            </div>

            {{-- KPI Cards --}}
            @php
                $totalBilik = $biliks->count();
                $aktifTerkunci = $biliks->filter(fn($b) => $b->is_active && $b->is_registered)->count();
                $menunggu = $biliks->filter(fn($b) => $b->is_active && !$b->is_registered)->count();
                $dicabut = $biliks->filter(fn($b) => !$b->is_active)->count();
            @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Bilik</p>
                    <p class="text-3xl font-black text-gray-900 mt-1">{{ $totalBilik }}</p>
                </div>
                <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">PC Terkunci / Aktif</p>
                    <p class="text-3xl font-black text-emerald-700 mt-1">{{ $aktifTerkunci }}</p>
                </div>
                <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Menunggu Registrasi</p>
                    <p class="text-3xl font-black text-amber-700 mt-1">{{ $menunggu }}</p>
                </div>
                <div class="bg-rose-50 rounded-2xl border border-rose-200 p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Akses Dicabut</p>
                    <p class="text-3xl font-black text-rose-700 mt-1">{{ $dicabut }}</p>
                </div>
            </div>

            {{-- Kontrol Bilik Online (Pemilih dari Rumah) --}}
            @if($activePeriode)
                @php
                    $onlineOpen = $activePeriode->online_voting_enabled;
                    $onlineCode = $activePeriode->online_access_code ?? '-';
                    $onlineUrl = route('pilketos.online');
                    $waTemplate = "Assalamu'alaikum Wr. Wb.\nBagi siswa/i yang belum melakukan pemilihan Ketua & Wakil Ketua OSIS di sekolah, silakan melakukan *Voting Online Mandiri* melalui link berikut:\n\n🔗 Link: {$onlineUrl}\n🔑 Kode Akses: *{$onlineCode}*\n\nData yang perlu disiapkan:\n1. Kode Akses di atas\n2. NIS masing-masing\n\n_Catatan: Hanya berlaku 1x pilih bagi yang belum memilih di bilik sekolah._";
                @endphp
                <div class="bg-white rounded-3xl border {{ $onlineOpen ? 'border-emerald-300 shadow-emerald-100' : 'border-gray-200' }} p-6 shadow-sm space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-black uppercase tracking-wider {{ $onlineOpen ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $onlineOpen ? '● Bilik Online DIBUKA' : '○ Bilik Online DITUTUP' }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 font-mono">
                                    Suara Masuk: {{ number_format($onlineVoteCount) }}
                                </span>
                            </div>
                            <h4 class="text-lg font-black text-gray-900">Bilik Online (Voting Mandiri dari Rumah)</h4>
                            <p class="text-xs text-gray-500 max-w-2xl">
                                Memungkinkan siswa yang tidak hadir di sekolah untuk memilih secara aman menggunakan <strong>Kode Akses + NIS</strong>. Semua suara otomatis tercatat pada <strong>Bilik Online</strong>.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ $onlineUrl }}" target="_blank"
                               class="px-4 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                                Buka Halaman ↗
                            </a>
                            <form action="{{ route('osis.pilketos.bilik.online.toggle') }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-5 py-2.5 rounded-xl text-xs font-bold text-white shadow-sm transition {{ $onlineOpen ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700' }}">
                                    {{ $onlineOpen ? 'Tutup Bilik Online' : 'Buka Bilik Online' }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-3 border-t border-gray-100 items-center">
                        <div class="lg:col-span-5 bg-gray-50 rounded-2xl p-3.5 border border-gray-200 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Link Voting Online</div>
                                <div class="text-xs font-mono text-gray-700 truncate">{{ $onlineUrl }}</div>
                            </div>
                            <button type="button"
                                    onclick="navigator.clipboard.writeText(@js($onlineUrl)); this.innerText='Tersalin!'; setTimeout(() => this.innerText='Salin Link', 1500);"
                                    class="px-3 py-1.5 rounded-lg bg-white border border-gray-200 hover:bg-gray-100 text-[11px] font-bold text-gray-700 shrink-0">
                                Salin Link
                            </button>
                        </div>

                        <div class="lg:col-span-4 bg-amber-50 rounded-2xl p-3.5 border border-amber-200 flex items-center justify-between gap-3">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Kode Akses (Grup Wali Kelas)</div>
                                <div class="text-lg font-black font-mono tracking-widest text-amber-900">{{ $onlineCode }}</div>
                            </div>
                            <form action="{{ route('osis.pilketos.bilik.online.regenerate') }}" method="POST" onsubmit="return confirm('Ganti Kode Akses Bilik Online? Kode lama tidak akan bisa dipakai lagi.')">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-white border border-amber-300 hover:bg-amber-100 text-[11px] font-bold text-amber-800">
                                    Ganti Kode
                                </button>
                            </form>
                        </div>

                        <div class="lg:col-span-3 flex justify-end">
                            <button type="button"
                                    onclick="navigator.clipboard.writeText(@js($waTemplate)); this.innerText='Template WA Tersalin!'; setTimeout(() => this.innerText='Salin Pesan Grup WA', 1800);"
                                    class="w-full px-4 py-3 rounded-md bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold transition">
                                Salin Pesan Grup WA (Umum)
                            </button>
                        </div>
                    </div>

                    {{-- Broadcast Per Kelas & Guru/Pegawai (Daftar Belum Memilih + PDF) --}}
                    <div class="pt-4 border-t border-gray-100 space-y-4"
                         x-data="kelasBroadcastWidget(@js($kelasBroadcastData), @js($staffBroadcastData), @js($onlineUrl), @js($onlineCode), @js(route('osis.pilketos.bilik.online.unvoted-pdf')))">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <h5 class="text-sm font-black text-gray-900">Broadcast Per Kelas &amp; Guru / Pegawai (Belum Memilih)</h5>
                                <p class="text-xs text-gray-500">
                                    Pilih kelas siswa atau kelompok Guru &amp; Pegawai untuk menyalin pesan WA (beserta daftar Nama &amp; NIS/NIP) atau unduh PDF siap kirim ke grup WA.
                                </p>
                            </div>
                            <span class="text-[11px] font-semibold text-gray-500 font-mono shrink-0" x-text="classes.length + ' kelas • ' + staffGroups.length + ' grup guru/pegawai'"></span>
                        </div>

                        {{-- Quick-Select Guru & Pegawai --}}
                        <template x-if="staffGroups.length > 0">
                            <div class="flex flex-wrap items-center gap-2 p-3 rounded-md bg-indigo-50/70 border border-indigo-200/80">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-800 mr-1">
                                    Guru &amp; Pegawai:
                                </span>
                                <template x-for="sg in staffGroups" :key="sg.group">
                                    <button type="button"
                                            @click="selectItem(sg)"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold border transition-colors"
                                            :class="selected && selected.group === sg.group
                                                ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm'
                                                : 'bg-white hover:bg-indigo-50 text-indigo-800 border-indigo-200'">
                                        <span x-text="sg.label"></span>
                                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                              :class="selected && selected.group === sg.group
                                                  ? 'bg-white/20 text-white'
                                                  : (sg.belum_count > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700')"
                                              x-text="sg.belum_count > 0 ? (sg.belum_count + ' belum') : '100%'">
                                        </span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                            {{-- Searchable Class & Staff Selector --}}
                            <div class="lg:col-span-5 relative" @click.outside="open = false">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                                    Cari &amp; Pilih Kelas / Guru &amp; Pegawai
                                </label>
                                <div class="relative">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <input type="text"
                                           x-model="search"
                                           @focus="open = true"
                                           @input="open = true"
                                           placeholder="Ketik nama kelas atau Guru / Pegawai..."
                                           class="w-full pl-9 pr-9 py-2.5 rounded-md border border-gray-300 text-xs font-semibold text-gray-800 bg-white focus:border-rose-500 focus:ring-rose-500">
                                    <button type="button"
                                            x-show="search || selected"
                                            @click="clearSelection()"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm font-bold"
                                            title="Bersihkan pilihan">&times;</button>
                                </div>

                                <div x-show="open" x-cloak
                                     class="absolute z-30 mt-1 w-full bg-white border border-gray-200 rounded-md shadow-lg max-h-60 overflow-y-auto divide-y divide-gray-100">
                                    <template x-for="item in filteredItems" :key="(item.type || 'siswa') + '-' + (item.group || item.kelas)">
                                        <button type="button"
                                                @click="selectItem(item)"
                                                class="w-full px-3.5 py-2.5 text-left hover:bg-rose-50/70 flex items-center justify-between gap-2 transition-colors"
                                                :class="selected && selected.label === item.label && selected.type === item.type ? 'bg-rose-50' : ''">
                                            <div>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xs font-bold text-gray-800" x-text="item.label"></span>
                                                    <span x-show="item.type === 'staff'" class="px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-700 text-[9px] font-bold uppercase">Staff</span>
                                                </div>
                                                <div class="text-[11px] text-gray-500" x-text="'Total: ' + item.total + ' • Sudah: ' + item.sudah"></div>
                                            </div>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold shrink-0"
                                                  :class="item.belum_count > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'"
                                                  x-text="item.belum_count > 0 ? (item.belum_count + ' belum memilih') : '100% selesai'">
                                            </span>
                                        </button>
                                    </template>
                                    <div x-show="filteredItems.length === 0" class="px-3.5 py-4 text-center text-xs text-gray-400">
                                        Kelas / kelompok tidak ditemukan.
                                    </div>
                                </div>

                                {{-- Ringkasan Target Terpilih --}}
                                <template x-if="selected">
                                    <div class="mt-3 p-3.5 rounded-md bg-gray-50 border border-gray-200 space-y-2.5">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-black text-gray-800"
                                                  x-text="selected.type === 'staff' ? selected.label : ('Kelas ' + selected.label)"></span>
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                                  :class="selected.belum_count > 0 ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'"
                                                  x-text="selected.belum_count > 0 ? (selected.belum_count + ' Belum Memilih') : 'Semua Sudah Memilih'">
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2 text-center">
                                            <div class="bg-white rounded border border-gray-200 py-1.5">
                                                <div class="text-[10px] text-gray-400 font-bold uppercase">Total</div>
                                                <div class="text-sm font-black text-gray-800 font-mono" x-text="selected.total"></div>
                                            </div>
                                            <div class="bg-white rounded border border-emerald-200 py-1.5">
                                                <div class="text-[10px] text-emerald-600 font-bold uppercase">Sudah</div>
                                                <div class="text-sm font-black text-emerald-700 font-mono" x-text="selected.sudah"></div>
                                            </div>
                                            <div class="bg-white rounded border border-rose-200 py-1.5">
                                                <div class="text-[10px] text-rose-600 font-bold uppercase">Belum</div>
                                                <div class="text-sm font-black text-rose-700 font-mono" x-text="selected.belum_count"></div>
                                            </div>
                                        </div>

                                        {{-- Tombol Salin Pesan WA --}}
                                        <div class="space-y-2 pt-1">
                                            <button type="button"
                                                    @click="copyClassWa()"
                                                    :disabled="selected.belum_count === 0"
                                                    class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-md bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-xs font-semibold shadow-sm transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                                <span x-text="copied ? 'Pesan WA Tersalin!' : ('Salin Pesan Grup WA — ' + selected.label)"></span>
                                            </button>

                                            {{-- Tombol Download PDF Daftar Belum Memilih --}}
                                            <a :href="buildPdfUrl()"
                                               class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-md bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors">
                                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                <span x-text="'Download PDF Belum Memilih (' + selected.label + ')'"></span>
                                            </a>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Preview Pesan WA Siap Pakai --}}
                            <div class="lg:col-span-7">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                                    Pratinjau Pesan Broadcast Grup WA
                                </label>
                                <template x-if="!selected">
                                    <div class="rounded-md border border-dashed border-gray-300 bg-gray-50/70 p-6 text-center text-xs text-gray-500">
                                        Pilih tombol <strong>Guru &amp; Pegawai</strong> di atas atau pilih kelas di sebelah kiri untuk melihat pratinjau pesan WA (beserta daftar Nama &amp; NIS/NIP yang belum memilih) serta mengunduh dokumen PDF.
                                    </div>
                                </template>
                                <template x-if="selected && selected.belum_count === 0">
                                    <div class="rounded-md border border-emerald-200 bg-emerald-50 p-5 text-center space-y-1">
                                        <div class="text-sm font-black text-emerald-800" x-text="selected.label + ' sudah 100% memilih!'"></div>
                                        <p class="text-xs text-emerald-700">Tidak ada pemilih yang belum memilih pada kelompok ini. Anda tetap bisa mengunduh PDF konfirmasi jika diperlukan.</p>
                                    </div>
                                </template>
                                <template x-if="selected && selected.belum_count > 0">
                                    <pre class="rounded-md border border-gray-200 bg-slate-900 text-slate-100 p-4 text-[11px] leading-relaxed font-mono whitespace-pre-wrap max-h-72 overflow-y-auto" x-text="buildWaMessage()"></pre>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Form Tambah Bilik & Generate Otomatis --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                    <h4 class="text-sm font-black text-gray-800 mb-3">Tambah Bilik Suara Baru</h4>
                    <form action="{{ route('osis.pilketos.bilik.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf
                        <div class="sm:col-span-5">
                            <label class="block text-[11px] font-bold uppercase text-gray-500 mb-1">Nama / Nomor Bilik</label>
                            <input type="text" name="nama_bilik" value="Bilik {{ $nextNumber }}" placeholder="Contoh: Bilik {{ $nextNumber }}"
                                class="w-full rounded-xl border-gray-300 text-sm font-semibold focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold uppercase text-gray-500 mb-1">Kode Registrasi (Opsional)</label>
                            <input type="text" name="kode_registrasi" placeholder="Otomatis jika dikosongkan"
                                class="w-full rounded-xl border-gray-300 text-sm font-mono uppercase focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div class="sm:col-span-3">
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-sm">
                                + Tambah Bilik
                            </button>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                    <h4 class="text-sm font-black text-gray-800 mb-3">Generate Sekaligus</h4>
                    <form action="{{ route('osis.pilketos.bilik.generate-batch') }}" method="POST" class="flex items-end gap-3">
                        @csrf
                        <div class="flex-1">
                            <label class="block text-[11px] font-bold uppercase text-gray-500 mb-1">Jumlah Bilik</label>
                            <input type="number" name="jumlah" value="5" min="1" max="20"
                                class="w-full rounded-xl border-gray-300 text-sm font-bold focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <button type="submit"
                            class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition shadow-sm whitespace-nowrap">
                            ⚡ Generate Bilik
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tabel Bilik Suara --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-black text-gray-800 text-base">Daftar Perangkat &amp; Kode Registrasi Bilik</h4>
                        <p class="text-xs text-gray-400">Bagikan kode registrasi ke masing-masing PC bilik. Gunakan tombol <strong>Cabut Akses</strong> atau <strong>Reset PC</strong> jika perangkat bermasalah atau ingin dipindah.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Urutan / Bilik</th>
                                <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Kode Registrasi</th>
                                <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Status Perangkat</th>
                                <th class="px-5 py-3 text-left text-xs font-black text-gray-500 uppercase">Info PC &amp; Aktivitas</th>
                                <th class="px-5 py-3 text-center text-xs font-black text-gray-500 uppercase">Suara Masuk</th>
                                <th class="px-5 py-3 text-right text-xs font-black text-gray-500 uppercase">Aksi Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($biliks as $bilik)
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-8 h-8 rounded-xl bg-slate-900 text-white font-black text-xs flex items-center justify-center">
                                                #{{ $bilik->urutan }}
                                            </span>
                                            <div>
                                                <p class="font-black text-gray-900">{{ $bilik->nama_bilik }}</p>
                                                <p class="text-[11px] text-gray-400">ID #{{ $bilik->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="inline-flex items-center gap-2">
                                            <code class="px-3 py-1 rounded-lg bg-slate-100 border border-slate-200 font-mono font-black text-sm text-slate-900 tracking-wider">
                                                {{ $bilik->kode_registrasi }}
                                            </code>
                                            <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $bilik->kode_registrasi }}'); copiedId = {{ $bilik->id }}; setTimeout(() => copiedId = null, 1500)"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">
                                                <span x-show="copiedId !== {{ $bilik->id }}">Salin</span>
                                                <span x-show="copiedId === {{ $bilik->id }}" x-cloak>Tersalin ✓</span>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if(!$bilik->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-black">
                                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                                Akses Dicabut
                                            </span>
                                        @elseif($bilik->is_registered)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-black">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Terkunci &amp; Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-black">
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                Menunggu Registrasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-xs text-gray-600">
                                        @if($bilik->is_registered)
                                            <div>IP: <span class="font-mono font-semibold text-gray-800">{{ $bilik->registered_ip ?? '-' }}</span></div>
                                            <div class="text-[11px] text-gray-400">
                                                Terdaftar: {{ $bilik->registered_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}
                                                @if($bilik->last_seen_at)
                                                    &bull; Aktif {{ $bilik->last_seen_at->diffForHumans() }}
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Belum terhubung ke PC manapun</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-black text-xs">
                                            {{ $votesByBilik->get($bilik->nama_bilik, 0) }} Suara
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            @if($bilik->is_active)
                                                <form action="{{ route('osis.pilketos.bilik.reset-device', $bilik) }}" method="POST"
                                                    onsubmit="return confirm('Reset ikatan PC dan buat kode registrasi baru untuk {{ $bilik->nama_bilik }}?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition">
                                                        Reset &amp; Ganti Kode
                                                    </button>
                                                </form>
                                                <form action="{{ route('osis.pilketos.bilik.revoke', $bilik) }}" method="POST"
                                                    onsubmit="return confirm('Cabut akses PC {{ $bilik->nama_bilik }} sekarang?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                                                        Cabut Akses
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('osis.pilketos.bilik.activate', $bilik) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                                                        Aktifkan Lagi
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('osis.pilketos.bilik.destroy', $bilik) }}" method="POST"
                                                onsubmit="return confirm('Hapus {{ $bilik->nama_bilik }} secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada bilik suara yang dibuat. Klik <strong>⚡ Generate Bilik</strong> di atas untuk membuat 5 bilik sekaligus!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        function kelasBroadcastWidget(classes, staffGroups, onlineUrl, onlineCode, pdfBaseUrl) {
            return {
                classes: classes || [],
                staffGroups: staffGroups || [],
                onlineUrl: onlineUrl || '',
                onlineCode: onlineCode || '-',
                pdfBaseUrl: pdfBaseUrl || '',
                search: '',
                open: false,
                selected: null,
                copied: false,

                get allItems() {
                    return [...this.staffGroups, ...this.classes];
                },

                get filteredItems() {
                    const q = (this.search || '').trim().toLowerCase();
                    if (!q) return this.allItems;
                    return this.allItems.filter(c => (c.label || '').toLowerCase().includes(q));
                },

                selectItem(item) {
                    this.selected = item;
                    this.search = item.label;
                    this.open = false;
                    this.copied = false;
                },

                clearSelection() {
                    this.selected = null;
                    this.search = '';
                    this.open = false;
                    this.copied = false;
                },

                buildPdfUrl() {
                    if (!this.selected) return '#';
                    if (this.selected.type === 'staff' && this.selected.group) {
                        return this.pdfBaseUrl + '?group=' + encodeURIComponent(this.selected.group);
                    }
                    return this.pdfBaseUrl + '?kelas=' + encodeURIComponent(this.selected.kelas);
                },

                buildWaMessage() {
                    if (!this.selected) return '';
                    const isStaff = this.selected.type === 'staff';
                    const idLabel = isStaff ? 'NIP/ID' : 'NIS';

                    const lines = (this.selected.belum_list || []).map((s, idx) =>
                        `${idx + 1}. Nama : ${s.nama} | ${idLabel} : ${s.nis}`
                    );
                    const daftar = lines.join('\n');

                    if (isStaff) {
                        const targetLabel = this.selected.group === 'guru'
                            ? 'Bapak/Ibu Guru'
                            : (this.selected.group === 'pegawai' ? 'Bapak/Ibu Pegawai' : 'Bapak/Ibu Guru & Pegawai');

                        return `Assalamu'alaikum Wr. Wb.\n` +
                            `Yth. *${targetLabel} SMK Telkom Lampung*,\n\n` +
                            `Bagi ${targetLabel} di bawah ini yang belum melakukan pemilihan Ketua & Wakil Ketua OSIS di bilik sekolah, mohon berkenan untuk melakukan *Voting Online Mandiri* melalui link berikut:\n\n` +
                            `🔗 Link: ${this.onlineUrl}\n` +
                            `🔑 Kode Akses: *${this.onlineCode}*\n\n` +
                            `Data yang perlu dimasukkan:\n` +
                            `1. Kode Akses di atas\n` +
                            `2. NIP / ID masing-masing (tertera pada daftar di bawah)\n\n` +
                            `*Daftar ${this.selected.label} Belum Memilih:*\n` +
                            `${daftar}\n\n` +
                            `_Catatan: Hanya berlaku 1x pilih bagi yang belum memilih di bilik sekolah. Terima kasih atas partisipasinya._`;
                    }

                    return `Assalamu'alaikum Wr. Wb.\n` +
                        `Yth. Bapak/Ibu Wali Kelas & Siswa/i *Kelas ${this.selected.kelas}*,\n\n` +
                        `Bagi siswa/i *Kelas ${this.selected.kelas}* di bawah ini yang belum melakukan pemilihan Ketua & Wakil Ketua OSIS di sekolah, silakan segera melakukan *Voting Online Mandiri* melalui link berikut:\n\n` +
                        `🔗 Link: ${this.onlineUrl}\n` +
                        `🔑 Kode Akses: *${this.onlineCode}*\n\n` +
                        `Data yang perlu disiapkan:\n` +
                        `1. Kode Akses di atas\n` +
                        `2. NIS masing-masing (tertera pada daftar di bawah)\n\n` +
                        `*Daftar Siswa Belum Memilih (Kelas ${this.selected.kelas}):*\n` +
                        `${daftar}\n\n` +
                        `_Catatan: Hanya berlaku 1x pilih bagi yang belum memilih di bilik sekolah._`;
                },

                copyClassWa() {
                    if (!this.selected || this.selected.belum_count === 0) return;
                    const text = this.buildWaMessage();
                    navigator.clipboard.writeText(text).then(() => {
                        this.copied = true;
                        setTimeout(() => { this.copied = false; }, 2000);
                    });
                }
            };
        }
    </script>
</x-app-layout>
