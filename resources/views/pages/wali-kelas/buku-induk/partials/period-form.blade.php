@php
    $routePrefix = $routePrefix ?? (($isGlobal ?? false) ? 'buku-induk' : 'wali-kelas.buku-induk');
    $initialGrades = !empty($period?->grades) ? $period->grades : [['subject' => '', 'score' => '']];
    $initialExtracurriculars = !empty($period?->extracurriculars) ? $period->extracurriculars : [];
@endphp
<form method="POST" action="{{ route($routePrefix . '.periods.store', $student) }}"
    x-data='{
        grades: @json($initialGrades),
        extracurriculars: @json($initialExtracurriculars)
    }' class="space-y-6">
    @csrf
    @if($period)<input type="hidden" name="period_id" value="{{ $period->id }}">@endif

    <div class="grid gap-4 md:grid-cols-3">
        <label>
            <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-gray-600">Tahun Pelajaran</span>
            <input name="school_year" required value="{{ $period?->school_year }}" placeholder="Contoh: 2025/2026"
                   class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        </label>
        <label>
            <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-gray-600">Semester</span>
            <select name="semester" required class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="Ganjil" @selected($period?->semester === 'Ganjil')>Ganjil</option>
                <option value="Genap" @selected($period?->semester === 'Genap')>Genap</option>
            </select>
        </label>
        <label>
            <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-gray-600">Referensi Tahun SISFO</span>
            <select name="tahun_pelajaran_id" class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="">Tanpa referensi</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" @selected($period?->tahun_pelajaran_id === $year->id)>{{ $year->tahun }} · {{ $year->semester }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <div>
        <div class="mb-2 flex items-center justify-between">
            <h4 class="text-sm font-bold text-gray-900">Nilai Mata Pelajaran</h4>
            <button type="button" @click="grades.push({subject:'',score:''})"
                    class="px-2.5 py-1 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold">
                + Tambah Mapel
            </button>
        </div>
        <div class="space-y-2">
            <template x-for="(grade, index) in grades" :key="index">
                <div class="grid grid-cols-[1fr_120px_36px] gap-2">
                    <input :name="`grades[${index}][subject]`" x-model="grade.subject" placeholder="Nama mata pelajaran"
                           class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <input :name="`grades[${index}][score]`" x-model="grade.score" type="number" min="0" max="100" step="0.01" placeholder="Nilai (0-100)"
                           class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <button type="button" @click="grades.splice(index, 1)" title="Hapus baris"
                            class="rounded-md border border-gray-300 hover:bg-rose-50 hover:text-rose-600 text-gray-500">×</button>
                </div>
            </template>
            <p x-show="grades.length === 0" class="text-xs text-gray-400 italic">Belum ada mata pelajaran. Klik "+ Tambah Mapel" atau gunakan tombol Sinkron Otomatis dari SISFO.</p>
        </div>
    </div>

    <div>
        <div class="mb-2 flex items-center justify-between">
            <h4 class="text-sm font-bold text-gray-900">Kegiatan Ekstrakurikuler (Opsional)</h4>
            <button type="button" @click="extracurriculars.push({name:'',predicate:'Baik',description:''})"
                    class="px-2.5 py-1 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300 text-xs font-bold">
                + Tambah Ekstrakurikuler
            </button>
        </div>
        <div class="space-y-2">
            <template x-for="(activity, index) in extracurriculars" :key="index">
                <div class="grid gap-2 md:grid-cols-[1fr_150px_1.4fr_36px]">
                    <input :name="`extracurriculars[${index}][name]`" x-model="activity.name" placeholder="Nama kegiatan ekskul"
                           class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <input :name="`extracurriculars[${index}][predicate]`" x-model="activity.predicate" placeholder="Predikat (Sangat Baik/Baik)"
                           class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <input :name="`extracurriculars[${index}][description]`" x-model="activity.description" placeholder="Keterangan capaian"
                           class="rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                    <button type="button" @click="extracurriculars.splice(index, 1)" title="Hapus baris"
                            class="rounded-md border border-gray-300 hover:bg-rose-50 hover:text-rose-600 text-gray-500">×</button>
                </div>
            </template>
            <p x-show="extracurriculars.length === 0" class="text-xs text-gray-400 italic">Tidak ada kegiatan ekstrakurikuler yang dicatat pada semester ini.</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-buku-induk.input name="sick_days" label="Sakit (hari)" type="number" :value="$period?->sick_days ?? 0" />
        <x-buku-induk.input name="permitted_days" label="Izin (hari)" type="number" :value="$period?->permitted_days ?? 0" />
        <x-buku-induk.input name="absent_days" label="Tanpa Keterangan (hari)" type="number" :value="$period?->absent_days ?? 0" />
        <x-buku-induk.input name="conduct" label="Sikap / Perilaku" :value="$period?->conduct" placeholder="Sangat Baik / Baik" />
    </div>

    <x-buku-induk.textarea name="development_notes" label="Catatan Perkembangan Wali Kelas (Semester Ini)" :value="$period?->development_notes" />

    <div class="text-right">
        <button class="rounded-md bg-slate-900 px-5 py-2.5 text-xs font-bold text-white hover:bg-rose-600 transition-colors">
            {{ $period ? 'Perbarui Riwayat Semester' : 'Simpan Riwayat Semester' }}
        </button>
    </div>
</form>
