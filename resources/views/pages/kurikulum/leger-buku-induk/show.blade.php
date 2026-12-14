<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-gray-800 leading-tight">
                Matriks Leger Nilai &mdash; {{ $batch->class_name }} ({{ $batch->school_year }} &bull; {{ $batch->semester }})
            </h2>
            <p class="text-xs text-gray-500">
                Berkas sumber: {{ $batch->original_filename }}
                &bull; {{ $batch->matched_rows }} dari {{ $batch->total_rows }} peserta didik terhubung ke Buku Induk
            </p>
        </div>
    </x-slot>

    @php
        $subjectCols = $batch->subject_columns ?? [];
    @endphp

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-5">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        {{-- Toolbar --}}
        <div class="bg-white rounded-xl border border-gray-200/80 px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('kurikulum.leger-buku-induk.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
                    <span>Kembali ke Daftar Leger</span>
                </a>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-slate-800 text-[11px] font-bold">
                    TP {{ $batch->school_year }} &bull; Semester {{ $batch->semester }}
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md {{ $batch->unmatched_rows === 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }} text-[11px] font-bold">
                    {{ $batch->matched_rows }} / {{ $batch->total_rows }} Terhubung Buku Induk
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if($batch->unmatched_rows > 0)
                    <form method="POST" action="{{ route('kurikulum.leger-buku-induk.relink', $batch) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-sm transition-colors">
                            <span>Hubungkan Ulang Otomatis ({{ $batch->unmatched_rows }})</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Tabel Matriks Leger Nilai e-Rapor --}}
        <div class="overflow-hidden rounded-xl border border-gray-200/80 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="px-3 py-3 text-center font-bold w-10">No</th>
                            <th class="px-3 py-3 text-left font-bold min-w-[210px]">Peserta Didik (Excel e-Rapor)</th>
                            <th class="px-3 py-3 text-left font-bold min-w-[220px]">Status Buku Induk SISFO</th>
                            @foreach($subjectCols as $sc)
                                <th class="px-2 py-3 text-center font-bold font-mono" title="{{ $sc['code'] }}: {{ $sc['name'] }}">
                                    {{ $sc['code'] }}
                                </th>
                            @endforeach
                            <th class="px-2.5 py-3 text-center font-bold bg-slate-800">Jml</th>
                            <th class="px-2.5 py-3 text-center font-bold bg-slate-800">Rata²</th>
                            <th class="px-2 py-3 text-center font-bold bg-slate-800" title="Peringkat Kelas">Rank</th>
                            <th class="px-2 py-3 text-center font-bold bg-rose-950/60" title="Sakit">S</th>
                            <th class="px-2 py-3 text-center font-bold bg-rose-950/60" title="Izin">I</th>
                            <th class="px-2 py-3 text-center font-bold bg-rose-950/60" title="Alpa / Tanpa Keterangan">A</th>
                            <th class="px-3 py-3 text-left font-bold min-w-[160px]">Ekstrakurikuler</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($batch->entries as $entry)
                            @php
                                $gradesList = collect($entry->grades ?? []);
                                $ekskulList = collect($entry->extracurriculars ?? []);
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors {{ !$entry->master_siswa_id ? 'bg-amber-50/40' : '' }}">
                                <td class="px-3 py-2.5 text-center font-mono text-gray-500">{{ $entry->row_number }}</td>
                                <td class="px-3 py-2.5">
                                    <div class="font-bold text-gray-900">{{ $entry->student_name }}</div>
                                    <div class="text-[11px] font-mono text-gray-500">
                                        NISN: {{ $entry->nisn ?: '-' }}
                                        @if($entry->nis && $entry->nis !== '-')
                                            &bull; NIS: {{ $entry->nis }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2.5">
                                    @if($entry->student)
                                        <div class="inline-flex items-center gap-1 rounded-md bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[11px] font-bold text-emerald-700">
                                            ✓ {{ $entry->student->nama_lengkap }}
                                        </div>
                                        <div class="text-[10px] font-mono text-gray-500 mt-0.5">NIS SISFO: {{ $entry->student->nis }}</div>
                                    @else
                                        <form method="POST" action="{{ route('kurikulum.leger-buku-induk.entries.link', [$batch, $entry]) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <select name="master_siswa_id" required class="w-44 rounded-md border-amber-300 bg-white text-[11px] py-1 focus:border-rose-500 focus:ring-rose-500">
                                                <option value="">-- Pilih Siswa SISFO --</option>
                                                @foreach($candidateStudents as $cand)
                                                    <option value="{{ $cand->id }}">{{ $cand->nama_lengkap }} ({{ $cand->nis }})</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-2 py-1 rounded-md bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-bold">
                                                Hubungkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                @foreach($subjectCols as $sIdx => $sc)
                                    @php
                                        $gCell = $gradesList->get($sIdx);
                                        $scoreVal = $gCell['score'] ?? null;
                                    @endphp
                                    <td class="px-2 py-2.5 text-center font-mono {{ $scoreVal !== null && $scoreVal < 75 ? 'text-rose-600 font-bold' : 'text-gray-800' }}">
                                        {{ $scoreVal !== null ? (floor((float)$scoreVal) == (float)$scoreVal ? number_format((float)$scoreVal, 0) : number_format((float)$scoreVal, 1)) : '-' }}
                                    </td>
                                @endforeach
                                <td class="px-2.5 py-2.5 text-center font-mono font-bold bg-gray-50 text-gray-900">
                                    {{ $entry->total_score !== null ? number_format((float) $entry->total_score, 0) : '-' }}
                                </td>
                                <td class="px-2.5 py-2.5 text-center font-mono font-black bg-gray-50 text-indigo-700">
                                    {{ $entry->average_score !== null ? number_format((float) $entry->average_score, 2) : '-' }}
                                </td>
                                <td class="px-2 py-2.5 text-center font-mono font-bold bg-gray-50 text-gray-700">
                                    {{ $entry->class_rank ?: '-' }}
                                </td>
                                <td class="px-2 py-2.5 text-center font-mono text-gray-700">{{ $entry->sick_days }}</td>
                                <td class="px-2 py-2.5 text-center font-mono text-gray-700">{{ $entry->permitted_days }}</td>
                                <td class="px-2 py-2.5 text-center font-mono {{ $entry->absent_days > 0 ? 'text-rose-600 font-bold' : 'text-gray-700' }}">{{ $entry->absent_days }}</td>
                                <td class="px-3 py-2.5">
                                    @if($ekskulList->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($ekskulList as $ek)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold">
                                                    {{ $ek['name'] }}: <strong class="ml-0.5 text-slate-900">{{ $ek['code'] }}</strong>
                                                </span>
                                            @endforeach
                                        </div>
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

        {{-- Keterangan Singkatan Mata Pelajaran --}}
        @if(!empty($subjectCols))
            <div class="bg-white rounded-xl border border-gray-200/80 p-5 shadow-sm">
                <h3 class="text-xs font-black uppercase tracking-wider text-gray-700 border-b border-gray-100 pb-2.5 mb-3">
                    Keterangan Kode Mata Pelajaran (Terdeteksi dari Excel e-Rapor)
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 text-xs">
                    @foreach($subjectCols as $idx => $sc)
                        <div class="flex items-start gap-2 rounded-md bg-gray-50 px-3 py-2 border border-gray-100">
                            <span class="font-mono font-black text-rose-700 shrink-0">{{ $idx + 1 }}. {{ $sc['code'] }}</span>
                            <span class="text-gray-400">:</span>
                            <span class="text-gray-800 font-medium">{{ $sc['name'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
