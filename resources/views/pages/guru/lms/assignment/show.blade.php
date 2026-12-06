<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Tugas &amp; Pengumpulan</h2>
    </x-slot>

    <div class="py-6 sm:py-8 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumbs --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <nav class="flex items-center text-xs font-semibold text-gray-400 space-x-2">
                    <a href="{{ route('guru.lms.index') }}" class="hover:text-red-600 transition">Ruang Belajar</a>
                    <span>/</span>
                    <a href="{{ route('guru.lms.course.show', ['rombel' => $assignment->rombel_id, 'mapel' => $assignment->mata_pelajaran_id]) }}" class="hover:text-red-600 transition">Detail Kelas</a>
                    <span>/</span>
                    <span class="text-gray-800 font-bold truncate max-w-xs">{{ $assignment->title }}</span>
                </nav>

                <a href="{{ route('guru.lms.course.show', ['rombel' => $assignment->rombel_id, 'mapel' => $assignment->mata_pelajaran_id]) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-white border border-gray-300 text-gray-700 hover:text-red-600 rounded-lg text-xs font-bold transition shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Kelas
                </a>
            </div>

            {{-- Assignment Hero Detail --}}
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-6 sm:p-7 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-white border border-gray-200 text-gray-700 text-xs font-bold">
                                Poin Maksimal: {{ $assignment->points }}
                            </span>
                            @if($assignment->due_date)
                                <span class="px-2.5 py-0.5 rounded-md {{ $assignment->due_date->isPast() ? 'bg-red-50 text-red-700 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border text-xs font-bold">
                                    Tenggat: {{ $assignment->due_date->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-md bg-gray-200/70 text-gray-700 text-xs font-semibold">
                                    Tanpa Batas Waktu
                                </span>
                            @endif
                        </div>
                        <h1 class="text-2xl font-extrabold text-gray-900">{{ $assignment->title }}</h1>
                    </div>

                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="bg-white border border-gray-200 rounded-lg px-4 py-2.5 text-center shadow-sm">
                            <span class="block text-xl font-black text-indigo-700">{{ $assignment->submissions->count() }}</span>
                            <span class="text-[11px] text-gray-500 font-medium">Dikumpulkan</span>
                        </div>
                        <div class="bg-white border border-gray-200 rounded-lg px-4 py-2.5 text-center shadow-sm">
                            <span class="block text-xl font-black text-emerald-700">{{ $assignment->submissions->whereNotNull('grade')->count() }}</span>
                            <span class="text-[11px] text-gray-500 font-medium">Sudah Dinilai</span>
                        </div>
                    </div>
                </div>

                @if($assignment->description)
                    <div class="bg-white rounded-lg border border-gray-200 p-4 text-sm text-gray-700 leading-relaxed prose max-w-none">
                        {!! nl2br(e($assignment->description)) !!}
                    </div>
                @endif

                @if($assignment->file_path)
                    <div class="bg-white rounded-lg border border-gray-200 p-4 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5 text-xs font-semibold text-gray-700">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            Lampiran Soal / Instruksi
                        </div>
                        <a href="{{ Storage::url($assignment->file_path) }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-gray-800 hover:bg-gray-900 text-white rounded-lg text-xs font-bold transition shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Unduh Lampiran
                        </a>
                    </div>
                @endif
            </div>

            {{-- Submissions Table --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900">Daftar Pengumpulan Siswa</h3>
                    <span class="text-xs text-gray-500 font-medium">{{ $assignment->submissions->count() }} jawaban masuk</span>
                </div>

                @if($assignment->submissions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Submit</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nilai</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($assignment->submissions as $submission)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-3.5 font-semibold text-gray-900 whitespace-nowrap">
                                            {{ $submission->siswa->nama_lengkap ?? '-' }}
                                        </td>
                                        <td class="px-6 py-3.5 text-gray-600 text-xs whitespace-nowrap">
                                            {{ $submission->submitted_at->translatedFormat('d M Y, H:i') }} WIB
                                            @if($assignment->due_date && $submission->submitted_at->gt($assignment->due_date))
                                                <span class="ml-1.5 px-1.5 py-0.5 rounded bg-red-50 text-red-700 text-[10px] font-bold border border-red-200">Terlambat</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap">
                                            @if($submission->grade !== null)
                                                <span class="px-2.5 py-0.5 inline-flex text-xs font-bold rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">Dinilai</span>
                                            @else
                                                <span class="px-2.5 py-0.5 inline-flex text-xs font-bold rounded-md bg-amber-50 text-amber-700 border border-amber-200">Menunggu Nilai</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap font-bold text-gray-800">
                                            {{ $submission->grade ?? '-' }} <span class="text-gray-400 font-normal">/ {{ $assignment->points }}</span>
                                        </td>
                                        <td class="px-6 py-3.5 whitespace-nowrap text-right">
                                            <a href="{{ route('guru.lms.submission.show', $submission->id) }}"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold transition shadow-sm">
                                                Detail &amp; Nilai
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-10 text-center text-xs text-gray-400">
                        Belum ada siswa yang mengumpulkan jawaban untuk tugas ini.
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
