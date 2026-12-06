<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Buat Tugas Baru</h2>
    </x-slot>

    <div class="py-6 sm:py-8 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumbs --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <nav class="flex items-center text-xs font-semibold text-gray-400 space-x-2">
                    <a href="{{ route('guru.lms.index') }}" class="hover:text-red-600 transition">Ruang Belajar</a>
                    <span>/</span>
                    <a href="{{ route('guru.lms.course.show', ['rombel' => $rombel->id, 'mapel' => $mapel->id]) }}" class="hover:text-red-600 transition truncate max-w-xs">{{ $mapel->nama_mapel }}</a>
                    <span>/</span>
                    <span class="text-gray-800 font-bold">Buat Tugas</span>
                </nav>

                <a href="{{ route('guru.lms.course.show', ['rombel' => $rombel->id, 'mapel' => $mapel->id]) }}"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-white border border-gray-300 text-gray-700 hover:text-red-600 rounded-lg text-xs font-bold transition shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Kelas
                </a>
            </div>

            {{-- Form Card --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-white border border-gray-200 text-gray-700 text-xs font-bold uppercase tracking-wider mb-1">
                        {{ $rombel->kelas?->nama_kelas ?? $rombel->nama_rombel }}
                    </span>
                    <h3 class="text-lg font-extrabold text-gray-900">Buat Tugas Baru — {{ $mapel->nama_mapel }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tetapkan instruksi tugas, tenggat waktu pengumpulan, serta bobot poin maksimal.</p>
                </div>

                <form action="{{ route('guru.lms.assignment.store', ['rombel' => $rombel->id, 'mapel' => $mapel->id]) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf

                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Judul Tugas</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                            placeholder="Contoh: Tugas Praktik Normalisasi Tabel"
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-gray-500 focus:ring-gray-500">
                        @error('title')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Deskripsi / Instruksi</label>
                        <textarea id="description" name="description" rows="7" placeholder="Jelaskan detail pengerjaan tugas, format file yang dikumpulkan, dsb..."
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-gray-500 focus:ring-gray-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="due_date" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Tenggat Waktu (Deadline)</label>
                            <input id="due_date" type="datetime-local" name="due_date" value="{{ old('due_date') }}"
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-gray-500 focus:ring-gray-500">
                            @error('due_date')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="points" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Poin Maksimal</label>
                            <input id="points" type="number" name="points" value="{{ old('points', 100) }}" min="0" max="100" required
                                class="w-full rounded-lg border-gray-300 text-sm focus:border-gray-500 focus:ring-gray-500">
                            @error('points')
                                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="file" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Lampiran File (Opsional)</label>
                        <input id="file" type="file" name="file"
                            class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2 focus:outline-none">
                        <p class="mt-1 text-xs text-gray-500">Ukuran maksimal: 10MB.</p>
                        @error('file')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <button type="submit"
                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-xs uppercase tracking-wider transition shadow-sm">
                            Simpan Tugas
                        </button>
                        <a href="{{ route('guru.lms.course.show', ['rombel' => $rombel->id, 'mapel' => $mapel->id]) }}"
                            class="px-5 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 rounded-lg font-bold text-xs uppercase tracking-wider transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
