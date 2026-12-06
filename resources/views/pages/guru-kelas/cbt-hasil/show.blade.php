<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">{{ $quiz->fullname }}</h2>
    </x-slot>

    @php
        $routePrefix = request()->routeIs('kepala-sekolah.cbt-hasil.*')
            ? 'kepala-sekolah.cbt-hasil'
            : 'guru-kelas.cbt-hasil';
    @endphp

    <div class="py-6 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Top Info & Action Bar --}}
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-gray-900 text-base">{{ $quiz->fullname }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $quiz->category?->name }} &bull; {{ $quiz->shortname }} &bull; Ditarik: {{ $quiz->last_synced_at ? $quiz->last_synced_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB' : '-' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route($routePrefix . '.index') }}" class="px-3.5 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition-colors">
                        &larr; Kembali
                    </a>
                    <a href="{{ route($routePrefix . '.export-nilai', ['quiz' => $quiz->id, 'rombel' => $selectedRombel, 'kkm' => $kkm]) }}"
                        class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-sm transition-colors">
                        Download Nilai (.xlsx)
                    </a>
                    <a href="{{ route($routePrefix . '.export-analisis', ['quiz' => $quiz->id, 'rombel' => $selectedRombel, 'kkm' => $kkm]) }}"
                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors">
                        Download Analisis Butir Soal (.xlsx)
                    </a>
                </div>
            </div>
            {{-- Filter & Summary --}}
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <form method="GET" action="{{ route($routePrefix . '.show', $quiz) }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">Kelas / Rombel</label>
                        <select name="rombel" class="rounded-xl border-gray-300 text-sm">
                            <option value="ALL" @selected($selectedRombel === 'ALL')>Semua Kelas</option>
                            @foreach($rombels as $rm)
                                <option value="{{ $rm }}" @selected($selectedRombel === $rm)>{{ $rm }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-600 mb-1">KKM</label>
                        <input type="number" name="kkm" value="{{ $kkm }}" min="1" max="100" class="w-24 rounded-xl border-gray-300 text-sm">
                    </div>
                    <button type="submit" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase rounded-xl">
                        Filter
                    </button>
                </form>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center">
                    <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-[10px] font-bold uppercase text-gray-400">Selesai</div>
                        <div class="text-base font-black text-gray-800">{{ $stats['finished'] }} / {{ $stats['total'] }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-xl bg-indigo-50 border border-indigo-100">
                        <div class="text-[10px] font-bold uppercase text-indigo-500">Rata-rata</div>
                        <div class="text-base font-black text-indigo-700">{{ number_format($stats['avg'], 2) }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-100">
                        <div class="text-[10px] font-bold uppercase text-emerald-600">Tertinggi</div>
                        <div class="text-base font-black text-emerald-700">{{ number_format($stats['max'], 2) }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-xl bg-rose-50 border border-rose-100">
                        <div class="text-[10px] font-bold uppercase text-rose-500">Terendah</div>
                        <div class="text-base font-black text-rose-700">{{ number_format($stats['min'], 2) }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-100">
                        <div class="text-[10px] font-bold uppercase text-amber-600">Tuntas</div>
                        <div class="text-base font-black text-amber-700">{{ $stats['tuntas'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Table Siswa --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">No</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">NIS</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-600 uppercase">Nama Lengkap</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Kelas</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Ruang</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Status</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Durasi</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Benar</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Nilai Akhir</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Ketuntasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach($results as $idx => $res)
                                @php
                                    $isFin = $res->status === 'Selesai';
                                    $benar = $isFin && is_array($res->answers_scores) ? array_sum(array_map('intval', $res->answers_scores)) : null;
                                    $score = $res->final_score;
                                    $tuntas = $isFin && $score !== null && $score >= $kkm;
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2.5 text-center text-gray-500">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-2.5 text-center font-mono text-gray-600">{{ $res->username }}</td>
                                    <td class="px-4 py-2.5 font-semibold text-gray-900">{{ $res->nama_lengkap }}</td>
                                    <td class="px-4 py-2.5 text-center">{{ $res->rombel }}</td>
                                    <td class="px-4 py-2.5 text-center text-gray-500">{{ $res->ruang ?: '-' }}</td>
                                    <td class="px-4 py-2.5 text-center">
                                        <span class="px-2 py-0.5 rounded-full font-semibold {{ $isFin ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $res->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2.5 text-center text-gray-500">{{ $res->duration_minutes !== null ? $res->duration_minutes . ' mnt' : '-' }}</td>
                                    <td class="px-4 py-2.5 text-center font-semibold">{{ $benar !== null ? $benar . ' / ' . $quiz->question_count : '-' }}</td>
                                    <td class="px-4 py-2.5 text-center font-black text-sm {{ $isFin ? 'text-gray-900' : 'text-gray-400' }}">
                                        {{ $isFin && $score !== null ? number_format($score, 2) : '-' }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        @if($isFin)
                                            <span class="px-2 py-0.5 rounded-full font-bold {{ $tuntas ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                {{ $tuntas ? 'Tuntas' : 'Belum Tuntas' }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
