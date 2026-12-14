<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-gray-800 leading-tight">Leger Nilai e-Rapor untuk Buku Induk</h2>
            <p class="text-xs text-gray-500">
                Unggah file Excel Leger Nilai hasil export e-Rapor SMK per semester agar otomatis mengisi Poin G (Capaian Hasil Belajar &amp; Leger Nilai) pada Buku Induk peserta didik
            </p>
        </div>
    </x-slot>

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-5">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">Terjadi kendala saat memproses unggahan:</p>
                <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- KPI Summary --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Total Leger Kelas</div>
                <div class="text-2xl font-black text-gray-900 mt-1 font-mono">{{ number_format($stats['batches']) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Arsip kelas per semester</div>
            </div>
            <div class="bg-white rounded-xl border border-indigo-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Total Baris Nilai Siswa</div>
                <div class="text-2xl font-black text-indigo-700 mt-1 font-mono">{{ number_format($stats['total_rows']) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Rekap nilai semester terekam</div>
            </div>
            <div class="bg-white rounded-xl border border-emerald-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Terhubung ke Buku Induk</div>
                <div class="text-2xl font-black text-emerald-700 mt-1 font-mono">{{ number_format($stats['matched_rows']) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Siap tampil di PDF Buku Induk</div>
            </div>
            <div class="bg-white rounded-xl border border-amber-200/80 p-4 shadow-sm">
                <div class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Perlu Pemetaan Manual</div>
                <div class="text-2xl font-black text-amber-700 mt-1 font-mono">{{ number_format($stats['unmatched_rows']) }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">NISN/Nama belum cocok otomatis</div>
            </div>
        </div>

        {{-- Form Unggah Excel Leger e-Rapor --}}
        <div class="bg-white rounded-xl border border-gray-200/80 p-5 shadow-sm" x-data="{ selectedFiles: [] }">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-gray-100 pb-3.5 mb-4">
                <div>
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Unggah File Excel Leger Nilai e-Rapor</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Mendukung format standar export e-Rapor SMK (<code class="font-mono text-rose-700 bg-rose-50 px-1 rounded">f_leger_NAMA KELAS.xlsx</code>). Anda dapat memilih <strong>1 file</strong> atau <strong>banyak file kelas sekaligus</strong> dalam satu kali unggah.
                    </p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold shrink-0">
                    Deteksi Otomatis: Kelas &bull; TP &bull; Semester &bull; Keterangan Mapel
                </span>
            </div>

            <form method="POST" action="{{ route('kurikulum.leger-buku-induk.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid gap-4 lg:grid-cols-12 items-start">
                    <div class="lg:col-span-6">
                        <label class="block cursor-pointer rounded-lg border-2 border-dashed border-gray-300 bg-gray-50/70 p-5 text-center hover:border-rose-400 hover:bg-rose-50/30 transition-colors">
                            <svg class="mx-auto h-8 w-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9A5 5 0 1115.9 6H16a5 5 0 011 9.9M12 12v9m0-9-3 3m3-3 3 3"/>
                            </svg>
                            <span class="mt-2 block text-xs font-bold text-gray-800">Klik untuk memilih file Excel Leger e-Rapor (.xlsx / .xls)</span>
                            <span class="mt-0.5 block text-[11px] text-gray-500">Bisa pilih banyak file kelas sekaligus (maks. 10 MB per berkas)</span>
                            <input type="file" name="files[]" multiple required accept=".xlsx,.xls" class="sr-only"
                                   @change="selectedFiles = Array.from($event.target.files).map(f => f.name)">
                        </label>
                        <div x-show="selectedFiles.length > 0" x-cloak class="mt-2 rounded-md bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs text-emerald-800">
                            <span class="font-bold" x-text="selectedFiles.length + ' berkas dipilih: '"></span>
                            <span x-text="selectedFiles.join(', ')"></span>
                        </div>
                    </div>

                    <div class="lg:col-span-6 space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Tahun Pelajaran (Opsional)</label>
                                <input type="text" name="override_school_year" value="{{ old('override_school_year') }}"
                                       placeholder="Otomatis dari judul Excel (mis. 2025/2026)"
                                       class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-rose-500 focus:ring-rose-500">
                            </div>
                            <div>
                                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Semester (Opsional)</label>
                                <select name="override_semester" class="w-full rounded-md border-gray-300 text-xs py-2 focus:border-rose-500 focus:ring-rose-500">
                                    <option value="">-- Otomatis dari Judul Excel --</option>
                                    <option value="Ganjil" @selected(old('override_semester') === 'Ganjil')>Ganjil</option>
                                    <option value="Genap" @selected(old('override_semester') === 'Genap')>Genap</option>
                                </select>
                            </div>
                        </div>

                        <label class="flex items-start gap-2.5 rounded-lg border border-gray-200 bg-gray-50/70 p-3 cursor-pointer">
                            <input type="checkbox" name="sync_master_book" value="1" checked class="mt-0.5 rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            <span class="text-xs text-gray-700 leading-relaxed">
                                <strong class="font-bold text-gray-900">Sinkronkan langsung ke Poin G Buku Induk Siswa</strong><br>
                                Nilai mata pelajaran, ketidakhadiran (S/I/A), dan ekstrakurikuler pada semester ini langsung disatukan ke <em>Poin G (Capaian Hasil Belajar &amp; Leger Nilai Per Semester)</em> tanpa menduplikasi bagian nilai.
                            </span>
                        </label>

                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                <span>Proses &amp; Unggah Leger ke Buku Induk</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Filter Daftar Leger --}}
        <div class="bg-white rounded-xl border border-gray-200/80 p-4 shadow-sm">
            <form method="GET" action="{{ route('kurikulum.leger-buku-induk.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-3">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Tahun Pelajaran</label>
                    <select name="school_year" class="w-full rounded-md border-gray-300 text-xs py-2 focus:border-rose-500 focus:ring-rose-500">
                        <option value="">Semua Tahun Pelajaran</option>
                        @foreach($schoolYears as $sy)
                            <option value="{{ $sy }}" @selected(request('school_year') === $sy)>{{ $sy }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="lg:col-span-3">
                    <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Semester</label>
                    <select name="semester" class="w-full rounded-md border-gray-300 text-xs py-2 focus:border-rose-500 focus:ring-rose-500">
                        <option value="">Semua Semester</option>
                        <option value="Ganjil" @selected(request('semester') === 'Ganjil')>Ganjil</option>
                        <option value="Genap" @selected(request('semester') === 'Genap')>Genap</option>
                    </select>
                </div>
                <div class="lg:col-span-6 flex items-end gap-2">
                    <div class="flex-1">
                        <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-500">Cari Kelas / Berkas</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: X ANIMASI, XI RPL 1..."
                               class="w-full rounded-md border-gray-300 text-xs py-2 px-3 focus:border-rose-500 focus:ring-rose-500">
                    </div>
                    <button type="submit" class="px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['school_year', 'semester', 'search']))
                        <a href="{{ route('kurikulum.leger-buku-induk.index') }}" class="px-3 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Arsip Leger yang Sudah Diunggah --}}
        <div class="overflow-hidden rounded-xl border border-gray-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                        <tr class="text-left font-bold uppercase tracking-wider text-gray-500">
                            <th class="px-5 py-3.5 w-12">No</th>
                            <th class="px-5 py-3.5">Kelas / Rombel</th>
                            <th class="px-5 py-3.5">Tahun Pelajaran &amp; Semester</th>
                            <th class="px-5 py-3.5">Cakupan Mapel &amp; Ekskul</th>
                            <th class="px-5 py-3.5">Integrasi Buku Induk</th>
                            <th class="px-5 py-3.5">Diunggah Oleh</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($batches as $index => $batch)
                            @php
                                $subjectCount = count($batch->subject_columns ?? []);
                                $ekskulCount = count($batch->ekskul_columns ?? []);
                                $allMatched = $batch->total_rows > 0 && $batch->unmatched_rows === 0;
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-5 py-3.5 font-mono text-gray-400">{{ $batches->firstItem() + $index }}</td>
                                <td class="px-5 py-3.5">
                                    <div class="font-black text-gray-900 text-sm">{{ $batch->class_name }}</div>
                                    <div class="text-[11px] text-gray-500 font-mono truncate max-w-[220px]" title="{{ $batch->original_filename }}">
                                        {{ $batch->original_filename }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 font-bold text-[11px]">
                                        {{ $batch->school_year }} &bull; {{ $batch->semester }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-gray-800">{{ $subjectCount }} Mata Pelajaran</div>
                                    <div class="text-[11px] text-gray-500">{{ $ekskulCount }} kolom ekstrakurikuler</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-[11px] font-bold {{ $allMatched ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $batch->matched_rows }} / {{ $batch->total_rows }} Siswa Terhubung
                                    </span>
                                    @if($batch->unmatched_rows > 0)
                                        <div class="text-[10px] text-amber-700 mt-0.5">{{ $batch->unmatched_rows }} siswa perlu dipetakan</div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="font-semibold text-gray-700">{{ $batch->uploader?->name ?: '-' }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $batch->updated_at?->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('kurikulum.leger-buku-induk.show', $batch) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition-colors">
                                            <span>Lihat Matriks Leger</span>
                                        </a>
                                        <form method="POST" action="{{ route('kurikulum.leger-buku-induk.destroy', $batch) }}"
                                              onsubmit="return confirm('Hapus arsip leger {{ $batch->class_name }} ({{ $batch->school_year }} {{ $batch->semester }})?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-md border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-semibold transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center text-sm text-gray-500">
                                    Belum ada file Leger Nilai e-Rapor yang diunggah. Silakan unggah file <code class="font-mono text-xs bg-gray-100 px-1.5 py-0.5 rounded">f_leger_*.xlsx</code> pada form di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($batches->hasPages())
                <div class="border-t border-gray-100 px-5 py-4">{{ $batches->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
