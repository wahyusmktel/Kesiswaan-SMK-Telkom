<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Penilaian Tugas Siswa</h2>
    </x-slot>

    <div class="py-6 sm:py-8 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumbs --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <nav class="flex items-center text-xs font-semibold text-gray-400 space-x-2">
                    <a href="{{ route('guru.lms.index') }}" class="hover:text-red-600 transition">Ruang Belajar</a>
                    <span>/</span>
                    <a href="{{ route('guru.lms.assignment.show', $submission->lms_assignment_id) }}" class="hover:text-red-600 transition truncate max-w-xs">{{ $submission->assignment->title ?? 'Detail Tugas' }}</a>
                    <span>/</span>
                    <span class="text-gray-800 font-bold">{{ $submission->siswa->nama_lengkap ?? 'Siswa' }}</span>
                </nav>

                <a href="{{ route('guru.lms.assignment.show', $submission->lms_assignment_id) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-white border border-gray-300 text-gray-700 hover:text-red-600 rounded-lg text-xs font-bold transition shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Daftar Pengumpulan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Submission Details --}}
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-base font-bold text-gray-900">Detail Pengumpulan Jawaban</h3>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-400">Nama Siswa</span>
                                <span class="font-bold text-gray-900 text-sm mt-0.5 block">{{ $submission->siswa->nama_lengkap ?? '-' }}</span>
                            </div>

                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-400">Waktu Submit</span>
                                <span class="text-sm text-gray-700 mt-0.5 block">
                                    {{ $submission->submitted_at->translatedFormat('d M Y, H:i') }} WIB
                                    @if($submission->assignment?->due_date && $submission->submitted_at->gt($submission->assignment->due_date))
                                        <span class="ml-1.5 px-1.5 py-0.5 rounded bg-red-50 text-red-700 text-[10px] font-bold border border-red-200">Terlambat</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">Isi Jawaban</span>
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 text-sm text-gray-700 leading-relaxed min-h-[120px]">
                                @if($submission->content)
                                    {!! nl2br(e($submission->content)) !!}
                                @else
                                    <span class="text-gray-400 italic">Tidak ada jawaban teks (hanya lampiran).</span>
                                @endif
                            </div>
                        </div>

                        @if($submission->file_path)
                            <div class="pt-2">
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">Lampiran File Siswa</span>
                                <a href="{{ Storage::url($submission->file_path) }}" target="_blank"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white rounded-lg font-bold text-xs transition shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Download File Jawaban
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Grading Form --}}
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-base font-bold text-gray-900">Form Penilaian</h3>
                    </div>

                    <form action="{{ route('guru.lms.submission.grade', $submission->id) }}" method="POST" class="p-6 space-y-5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="grade" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                                Nilai (0 - {{ $submission->assignment->points ?? 100 }})
                            </label>
                            <input id="grade" type="number" name="grade" value="{{ old('grade', $submission->grade) }}"
                                min="0" max="{{ $submission->assignment->points ?? 100 }}" required
                                class="w-full rounded-lg border-gray-300 text-sm font-bold focus:border-gray-500 focus:ring-gray-500">
                            @error('grade')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="feedback" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Feedback / Komentar Guru</label>
                            <textarea id="feedback" name="feedback" rows="6" placeholder="Tuliskan catatan evaluasi atau apresiasi untuk siswa..."
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-gray-500 focus:ring-gray-500">{{ old('feedback', $submission->feedback) }}</textarea>
                            @error('feedback')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <button type="submit"
                                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider transition shadow-sm">
                                Simpan Nilai
                            </button>
                            <a href="{{ route('guru.lms.assignment.show', $submission->lms_assignment_id) }}"
                                class="px-5 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-lg font-bold text-xs uppercase tracking-wider transition">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
