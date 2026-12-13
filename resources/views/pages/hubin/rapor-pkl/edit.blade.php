<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-lg text-gray-800 leading-tight">Isi Rapor PKL &mdash; {{ $siswa->nama_lengkap }}</h2>
            <p class="text-xs text-gray-500">
                NIS {{ $siswa->nis }} &bull; NISN {{ $rapor->nisn ?: '-' }} &bull; Kelas {{ $rapor->kelas ?: '-' }}
            </p>
        </div>
    </x-slot>

    @php
        $initialItems = old('items', $rapor->items ?: \App\Models\PrakerinRapor::defaultItems());
        $defaultStandardItems = \App\Models\PrakerinRapor::defaultItems();
    @endphp

    <div class="py-6 w-full" x-data="raporPklEditApp(@js($initialItems), @js($defaultStandardItems))">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-5">

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800">
                    <div class="font-bold mb-1">Periksa kembali isian berikut:</div>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Action Toolbar --}}
            <div class="bg-white rounded-xl border border-gray-200/80 px-4 py-3 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('hubin.rapor-pkl.index', $rapor->kelas ? ['kelas' => $rapor->kelas] : []) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
                        <span>Daftar Siswa</span>
                    </a>

                    @if($prevSiswa)
                        <a href="{{ route('hubin.rapor-pkl.edit', $prevSiswa) }}"
                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold"
                           title="Sebelumnya: {{ $prevSiswa->nama_lengkap }}">
                            &larr; Sebelumnya
                        </a>
                    @endif
                    @if($nextSiswa)
                        <a href="{{ route('hubin.rapor-pkl.edit', $nextSiswa) }}"
                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold"
                           title="Berikutnya: {{ $nextSiswa->nama_lengkap }}">
                            Berikutnya &rarr;
                        </a>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('hubin.rapor-pkl.sync', $siswa) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors"
                                title="Tarik ulang data Tempat PKL, Pembimbing, Wali Kelas, Kepsek &amp; Ketidakhadiran dari SISFO">
                            <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Sinkron Data PKL &amp; Absensi</span>
                        </button>
                    </form>

                    <a href="{{ route('hubin.rapor-pkl.pdf', $siswa) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-5h12v9H6v-9z"/></svg>
                        <span>Preview PDF Rapor A4</span>
                    </a>

                    <a href="{{ route('hubin.rapor-pkl.pdf', ['siswa' => $siswa->id, 'download' => 1]) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Download PDF</span>
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('hubin.rapor-pkl.update', $siswa) }}" class="space-y-5">
                @csrf
                @method('PUT')
                @if($nextSiswa)
                    <input type="hidden" name="next_siswa_id" value="{{ $nextSiswa->id }}">
                @endif

                {{-- 1. Identitas Siswa & Penempatan PKL --}}
                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">1. Identitas Peserta Didik &amp; Tempat PKL</h3>
                            <p class="text-xs text-gray-500">Otomatis terisi dari data Rombel PKL &amp; Dapodik, dapat disesuaikan jika diperlukan.</p>
                        </div>
                        <span class="text-xs font-mono font-bold text-gray-500">{{ mb_strtoupper($siswa->nama_lengkap) }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $rapor->tahun_ajaran) }}" required placeholder="2024/2025"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">NISN</label>
                            <input type="text" name="nisn" value="{{ old('nisn', $rapor->nisn) }}"
                                   class="w-full rounded-md border-gray-300 text-sm font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kelas</label>
                            <input type="text" name="kelas" value="{{ old('kelas', $rapor->kelas) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tempat PKL (Mitra DUDI)</label>
                            <input type="text" name="tempat_pkl" value="{{ old('tempat_pkl', $rapor->tempat_pkl) }}" placeholder="Contoh: PLN Icon Plus Bandar Lampung"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Program Keahlian</label>
                            <input type="text" name="program_keahlian" value="{{ old('program_keahlian', $rapor->program_keahlian) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Konsentrasi Keahlian</label>
                            <input type="text" name="konsentrasi_keahlian" value="{{ old('konsentrasi_keahlian', $rapor->konsentrasi_keahlian) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Mulai PKL</label>
                            <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $rapor->tanggal_mulai?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Selesai PKL</label>
                            <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $rapor->tanggal_selesai?->format('Y-m-d')) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Instruktur (Industri)</label>
                            <input type="text" name="nama_instruktur" value="{{ old('nama_instruktur', $rapor->nama_instruktur) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Pembimbing (Sekolah)</label>
                            <input type="text" name="nama_pembimbing" value="{{ old('nama_pembimbing', $rapor->nama_pembimbing) }}"
                                   class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                    </div>
                </div>

                {{-- 2. Tabel Tujuan Pembelajaran, Skor & Deskripsi --}}
                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <div class="border-b border-gray-100 pb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">2. Capaian Tujuan Pembelajaran PKL</h3>
                            <p class="text-xs text-gray-500">4 Tujuan Pembelajaran standar e-Rapor SMK sudah terisi otomatis, cukup masukkan skor.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-2.5 py-1">
                                <span class="text-[11px] font-bold text-gray-600">Isi Cepat Skor:</span>
                                <input type="number" x-model="quickScore" min="0" max="100" placeholder="90"
                                       class="w-16 rounded border-gray-300 text-xs py-1 px-2 font-mono font-bold text-center">
                                <button type="button" @click="applyQuickScore()"
                                        class="px-2.5 py-1 rounded bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold">
                                    Terapkan
                                </button>
                            </div>

                            <button type="button" @click="resetStandardTp()"
                                    class="px-2.5 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold">
                                Reset 4 TP Standar
                            </button>

                            <button type="button" @click="addRow()"
                                    class="px-2.5 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold">
                                + Tambah TP
                            </button>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 p-3.5 rounded-lg border border-gray-200 bg-gray-50/50 items-start">
                                <div class="lg:col-span-5">
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1"
                                           x-text="'Tujuan Pembelajaran #' + (idx + 1)"></label>
                                    <textarea :name="`items[${idx}][tujuan_pembelajaran]`" x-model="item.tujuan_pembelajaran" rows="3" required
                                              class="w-full rounded-md border-gray-300 text-xs leading-relaxed"></textarea>
                                </div>
                                <div class="lg:col-span-1">
                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1 text-center">Skor</label>
                                    <input type="number" :name="`items[${idx}][skor]`" x-model="item.skor" min="0" max="100" placeholder="90"
                                           class="w-full rounded-md border-gray-300 text-sm font-mono font-black text-center py-2">
                                </div>
                                <div class="lg:col-span-6">
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-gray-500">Deskripsi Capaian</label>
                                        <button type="button" x-show="items.length > 1" @click="items.splice(idx, 1)"
                                                class="text-[11px] font-bold text-rose-600 hover:underline">Hapus Baris</button>
                                    </div>
                                    <textarea :name="`items[${idx}][deskripsi]`" x-model="item.deskripsi" rows="3"
                                              class="w-full rounded-md border-gray-300 text-xs leading-relaxed"></textarea>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 3. Catatan, Ketidakhadiran & Penandatangan --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <div class="lg:col-span-6 bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">3. Catatan &amp; Ketidakhadiran PKL</h3>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Catatan</label>
                            <textarea name="catatan" rows="3" class="w-full rounded-md border-gray-300 text-xs leading-relaxed">{{ old('catatan', $rapor->catatan) }}</textarea>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Sakit (hari)</label>
                                <input type="number" name="sakit" min="0" value="{{ old('sakit', $rapor->sakit ?? 0) }}" required
                                       class="w-full rounded-md border-gray-300 text-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Ijin (hari)</label>
                                <input type="number" name="izin" min="0" value="{{ old('izin', $rapor->izin ?? 0) }}" required
                                       class="w-full rounded-md border-gray-300 text-sm font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Tanpa Ket. (hari)</label>
                                <input type="number" name="tanpa_keterangan" min="0" value="{{ old('tanpa_keterangan', $rapor->tanpa_keterangan ?? 0) }}" required
                                       class="w-full rounded-md border-gray-300 text-sm font-mono">
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6 bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">4. Penandatangan &amp; Tanggal Rapor</h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Wali Kelas</label>
                                <input type="text" name="wali_kelas_nama" value="{{ old('wali_kelas_nama', $rapor->wali_kelas_nama) }}"
                                       class="w-full rounded-md border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">NIP Wali Kelas (Opsional)</label>
                                <input type="text" name="wali_kelas_nip" value="{{ old('wali_kelas_nip', $rapor->wali_kelas_nip) }}"
                                       class="w-full rounded-md border-gray-300 text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Kepala Sekolah</label>
                                <input type="text" name="kepala_sekolah_nama" value="{{ old('kepala_sekolah_nama', $rapor->kepala_sekolah_nama) }}"
                                       class="w-full rounded-md border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">NIP Kepala Sekolah</label>
                                <input type="text" name="kepala_sekolah_nip" value="{{ old('kepala_sekolah_nip', $rapor->kepala_sekolah_nip) }}"
                                       class="w-full rounded-md border-gray-300 text-xs font-mono">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Kota Cetak</label>
                                <input type="text" name="kota_rapor" value="{{ old('kota_rapor', $rapor->kota_rapor) }}"
                                       class="w-full rounded-md border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Rapor</label>
                                <input type="date" name="tanggal_rapor" value="{{ old('tanggal_rapor', $rapor->tanggal_rapor?->format('Y-m-d')) }}"
                                       class="w-full rounded-md border-gray-300 text-xs">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Teks Footer Kanan Bawah</label>
                                <input type="text" name="footer_right_text" value="{{ old('footer_right_text', $rapor->footer_right_text) }}"
                                       class="w-full rounded-md border-gray-300 text-xs">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bottom Save Bar --}}
                <div class="bg-white rounded-xl border border-gray-200/80 px-5 py-4 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-xs text-gray-500">
                        Rata-rata skor saat ini: <strong class="text-gray-900 font-mono" x-text="averageScore"></strong>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="submit" name="submit_action" value="save"
                                class="px-5 py-2.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition-colors">
                            Simpan Rapor PKL
                        </button>
                        @if($nextSiswa)
                            <button type="submit" name="submit_action" value="save_and_next"
                                    class="px-5 py-2.5 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition-colors">
                                Simpan &amp; Lanjut ({{ \Illuminate\Support\Str::limit($nextSiswa->nama_lengkap, 20) }}) &rarr;
                            </button>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function raporPklEditApp(initialItems, standardItems) {
            return {
                items: initialItems && initialItems.length ? initialItems : JSON.parse(JSON.stringify(standardItems)),
                standardItems: standardItems || [],
                quickScore: 90,

                get averageScore() {
                    const nums = this.items
                        .map(i => parseFloat(i.skor))
                        .filter(v => !isNaN(v));
                    if (!nums.length) return '-';
                    return (nums.reduce((a, b) => a + b, 0) / nums.length).toFixed(1);
                },

                applyQuickScore() {
                    if (this.quickScore === '' || this.quickScore === null) return;
                    const val = Math.min(100, Math.max(0, parseInt(this.quickScore, 10) || 0));
                    this.items.forEach(row => { row.skor = val; });
                },

                resetStandardTp() {
                    const existingScores = this.items.map(i => i.skor);
                    this.items = JSON.parse(JSON.stringify(this.standardItems)).map((row, idx) => ({
                        ...row,
                        skor: existingScores[idx] ?? row.skor
                    }));
                },

                addRow() {
                    this.items.push({
                        tujuan_pembelajaran: '',
                        skor: this.quickScore || '',
                        deskripsi: ''
                    });
                }
            };
        }
    </script>
</x-app-layout>
