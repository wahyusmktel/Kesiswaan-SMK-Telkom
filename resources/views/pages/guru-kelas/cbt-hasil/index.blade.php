<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    Hasil Ujian &amp; Analisis Butir Soal CBT
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Unduh daftar nilai ujian dan laporan analisis butir soal lengkap (.xlsx) langsung dari data yang telah ditarik Kurikulum.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Data Diperbarui:
                    <span class="font-bold">
                        {{ $setting->last_synced_at ? $setting->last_synced_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : 'Belum tersedia' }}
                    </span>
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Bar --}}
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <form method="GET" action="{{ route('guru-kelas.cbt-hasil.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-4">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Kategori / Periode Ujian</label>
                        <select name="category_id" class="w-full rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) $selectedCategory === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Filter Kelas / Rombel</label>
                        <select name="rombel" class="w-full rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Semua Rombel --</option>
                            @foreach($rombels as $rm)
                                <option value="{{ $rm }}" @selected((string) $selectedRombel === (string) $rm)>{{ $rm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Cari Mata Pelajaran</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Matematika, B. Indonesia..."
                            class="w-full rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-sm transition">
                            Terapkan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Table Mapel --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Daftar Mata Pelajaran Tersedia</h3>
                        <p class="text-xs text-gray-500">
                            Menampilkan {{ $quizzes->count() }} mata pelajaran.
                            @if($selectedRombel && $selectedRombel !== 'ALL')
                                File Excel akan difilter khusus kelas <strong>{{ $selectedRombel }}</strong>.
                            @else
                                Anda juga dapat memilih filter kelas/rombel sebelum mengunduh.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-600 uppercase">Kategori &amp; Mapel</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-600 uppercase">Kelas / Rombel</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Soal</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Selesai</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Rata-rata</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Tarik Terakhir</th>
                                <th class="px-4 py-3 text-right font-bold text-gray-600 uppercase">Download &amp; Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($quizzes as $qz)
                                @php
                                    $rmList = $rombelByQuiz[$qz->id] ?? [];
                                    $stat = $avgByQuiz[$qz->id] ?? ['total' => $qz->enrolled_count, 'finished' => $qz->finished_count, 'avg' => null];
                                    $exportParams = array_filter(['rombel' => $selectedRombel ?: null]);
                                @endphp
                                <tr class="hover:bg-indigo-50/30 transition" x-data="{ kkm: 75 }">
                                    <td class="px-4 py-3.5">
                                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold mb-1">
                                            {{ $qz->category?->name ?? '-' }}
                                        </span>
                                        <div class="font-bold text-gray-900 text-sm">{{ $qz->fullname }}</div>
                                        <div class="text-[11px] text-gray-400 font-mono">{{ $qz->shortname }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-wrap gap-1 max-w-xs">
                                            @foreach($rmList as $rm)
                                                <span class="px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-semibold border border-indigo-100">{{ $rm }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-bold text-gray-700">{{ $qz->question_count }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">
                                            {{ $stat['finished'] }} / {{ $stat['total'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-bold text-gray-800">
                                        {{ $stat['avg'] !== null ? number_format($stat['avg'], 2) : '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center text-gray-500">
                                        {{ $qz->last_synced_at ? $qz->last_synced_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            <label class="inline-flex items-center gap-1 bg-gray-100 rounded-lg px-2 py-1 text-[11px] font-bold text-gray-600" title="KKM untuk kolom ketuntasan">
                                                KKM
                                                <input type="number" x-model="kkm" min="1" max="100" class="w-12 text-center rounded border-gray-300 text-xs py-0.5 px-1">
                                            </label>
                                            <a href="{{ route('guru-kelas.cbt-hasil.show', array_merge(['quiz' => $qz->id], $exportParams)) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                                                Lihat
                                            </a>
                                            <a :href="'{{ route('guru-kelas.cbt-hasil.export-nilai', array_merge(['quiz' => $qz->id], $exportParams)) }}' + ( '{{ $selectedRombel }}' ? '&' : '?' ) + 'kkm=' + kkm"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Nilai
                                            </a>
                                            <a :href="'{{ route('guru-kelas.cbt-hasil.export-analisis', array_merge(['quiz' => $qz->id], $exportParams)) }}' + ( '{{ $selectedRombel }}' ? '&' : '?' ) + 'kkm=' + kkm"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Analisis Butir Soal
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                                        Belum ada data hasil ujian CBT yang ditarik oleh Waka Kurikulum.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
