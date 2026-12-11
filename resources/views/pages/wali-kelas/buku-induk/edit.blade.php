<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-bold text-gray-800 leading-tight">Buku Induk &mdash; {{ $student->nama_lengkap }}</h2>
            <p class="text-xs text-gray-500">
                NIS {{ $student->nis }}
                &bull; NISN {{ $student->dapodik?->nisn ?: '-' }}
                &bull; Kelas {{ $rombel?->kelas?->nama_kelas ?? $student->dapodik?->rombel_saat_ini ?? '-' }}
            </p>
        </div>
    </x-slot>

    @php
        $errorFields = $errors->keys();
        $initialTab = collect($errorFields)->contains(fn ($field) => str_starts_with($field, 'grades') || str_starts_with($field, 'extracurriculars') || in_array($field, ['school_year', 'semester', 'sick_days', 'permitted_days', 'absent_days', 'conduct', 'development_notes'], true))
            ? 'academic'
            : (collect($errorFields)->contains(fn ($field) => str_starts_with($field, 'files') || in_array($field, ['category', 'title'], true)) ? 'attachments' : ($errors->any() ? 'history' : 'identity'));

        $initialScholarships = data_get($book->additional_data, 'scholarships', []);
        if (empty($initialScholarships)) {
            $initialScholarships = [];
        }
    @endphp

    <div class="w-full px-4 py-6 sm:px-6 lg:px-8 space-y-5" x-data="{ tab: @js($initialTab) }">
        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-disc pl-5 text-xs space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Action Toolbar --}}
        <div class="bg-white rounded-xl border border-gray-200/80 px-4 py-3 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('buku-induk.index', $rombel ? ['rombel_id' => $rombel->id] : []) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 text-xs font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/></svg>
                    <span>Kembali</span>
                </a>

                @if($book->completed_at)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold">
                        ● Buku Induk Lengkap ({{ $book->completed_at->format('d/m/Y') }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold">
                        ◐ Dalam Pengisian
                    </span>
                @endif

                @if($book->updater)
                    <span class="text-[11px] text-gray-400">Terakhir diperbarui oleh {{ $book->updater->name }}</span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('buku-induk.sync-sisfo', $student) }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-white hover:bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-semibold transition-colors"
                            title="Tarik otomatis nilai ujian semester, data Dapodik &amp; PKL dari SISFO">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Sinkron Nilai &amp; PKL dari SISFO</span>
                    </button>
                </form>

                <a href="{{ route('buku-induk.print-student', $student) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2m-12-5h12v9H6v-9z"/></svg>
                    <span>Pratinjau &amp; Cetak PDF A4</span>
                </a>

                <a href="{{ route('buku-induk.print-student', ['student' => $student->id, 'download' => 1]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Download PDF A4</span>
                </a>
            </div>
        </div>

        {{-- Navigation Tabs --}}
        <div class="bg-white rounded-xl border border-gray-200/80 px-3 shadow-sm overflow-x-auto">
            <nav class="flex min-w-max gap-1" aria-label="Bagian Buku Induk">
                @foreach([
                    'identity' => '1. Identitas & Keluarga (Dapodik)',
                    'history' => '2. Penerimaan, Kesehatan & Beasiswa',
                    'smk_ending' => '3. PKL, Prestasi, BK & Kelulusan',
                    'academic' => '4. Akademik Semester (' . $book->periods->count() . ')',
                    'attachments' => '5. Pas Foto & Lampiran (' . $book->attachments->count() . ')',
                ] as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'"
                        :class="tab === '{{ $key }}' ? 'border-rose-600 text-rose-700' : 'border-transparent text-gray-500 hover:text-gray-800'"
                        class="border-b-2 px-4 py-3.5 text-xs font-bold transition-colors">{{ $label }}</button>
                @endforeach
            </nav>
        </div>

        {{-- TAB 1: IDENTITAS & KELUARGA --}}
        <section x-show="tab === 'identity'" x-cloak class="space-y-5">
            <div class="grid gap-5 xl:grid-cols-2">
                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3 mb-4">Identitas Diri Peserta Didik</h3>
                    <dl class="grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2 text-xs">
                        @foreach([
                            'Nama Lengkap' => $student->nama_lengkap,
                            'NIS / NIPD' => $student->nis . ' / ' . ($student->dapodik?->nipd ?: '-'),
                            'NISN' => $student->dapodik?->nisn,
                            'NIK' => $student->dapodik?->nik,
                            'Nomor Kartu Keluarga' => $student->dapodik?->no_kk,
                            'No. Akta Kelahiran' => $student->dapodik?->no_registrasi_akta_lahir,
                            'Tempat, Tanggal Lahir' => trim(($student->tempat_lahir ?: $student->dapodik?->tempat_lahir ?: '-') . ', ' . (($student->tanggal_lahir ?: $student->dapodik?->tanggal_lahir)?->locale('id')->translatedFormat('d F Y') ?: '-')),
                            'Jenis Kelamin' => ($student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'),
                            'Agama' => $student->dapodik?->agama,
                            'Anak ke / Jml Saudara' => ($student->dapodik?->anak_ke_berapa ?: '-') . ' / ' . ($student->dapodik?->jumlah_saudara_kandung ?? '-'),
                            'Alamat Lengkap' => implode(', ', array_filter([$student->dapodik?->alamat ?: $student->alamat, $student->dapodik?->kelurahan, $student->dapodik?->kecamatan])),
                            'Jenis Tinggal & Transpor' => ($student->dapodik?->jenis_tinggal ?: '-') . ' • ' . ($student->dapodik?->alat_transportasi ?: '-'),
                            'Telepon / HP' => $student->dapodik?->hp ?: $student->dapodik?->telepon,
                            'Email' => $student->dapodik?->email,
                            'Tinggi / Berat / Lingkar' => ($student->dapodik?->tinggi_badan ?: '-') . ' cm / ' . ($student->dapodik?->berat_badan ?: '-') . ' kg / ' . ($student->dapodik?->lingkar_kepala ?: '-') . ' cm',
                            'KIP / KPS / PIP' => 'KIP: ' . ($student->dapodik?->penerima_kip ?: '-') . ' • KPS: ' . ($student->dapodik?->penerima_kps ?: '-') . ' • PIP: ' . ($student->dapodik?->layak_pip ?: '-'),
                        ] as $label => $value)
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-wider text-gray-400">{{ $label }}</dt>
                                <dd class="mt-0.5 font-semibold text-gray-800">{{ filled($value) ? $value : '-' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Data Orang Tua Kandung &amp; Wali</h3>
                    @foreach([
                        'Ayah Kandung' => [$student->dapodik?->nama_ayah, $student->dapodik?->nik_ayah, $student->dapodik?->tahun_lahir_ayah, $student->dapodik?->jenjang_pendidikan_ayah, $student->dapodik?->pekerjaan_ayah, $student->dapodik?->penghasilan_ayah],
                        'Ibu Kandung' => [$student->dapodik?->nama_ibu, $student->dapodik?->nik_ibu, $student->dapodik?->tahun_lahir_ibu, $student->dapodik?->jenjang_pendidikan_ibu, $student->dapodik?->pekerjaan_ibu, $student->dapodik?->penghasilan_ibu],
                        'Wali Siswa' => [$student->dapodik?->nama_wali, $student->dapodik?->nik_wali, $student->dapodik?->tahun_lahir_wali, $student->dapodik?->jenjang_pendidikan_wali, $student->dapodik?->pekerjaan_wali, $student->dapodik?->penghasilan_wali],
                    ] as $relation => $values)
                        <div class="rounded-lg border border-gray-200 bg-gray-50/60 p-3.5 grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                            <div><span class="text-[10px] font-bold uppercase text-rose-600 block">{{ $relation }}</span><strong class="text-gray-900">{{ $values[0] ?: '-' }}</strong></div>
                            <div><span class="text-[10px] font-bold uppercase text-gray-400 block">NIK / Thn Lahir</span><span class="text-gray-700">{{ ($values[1] ?: '-') . ' (' . ($values[2] ?: '-') . ')' }}</span></div>
                            <div><span class="text-[10px] font-bold uppercase text-gray-400 block">Pendidikan</span><span class="text-gray-700">{{ $values[3] ?: '-' }}</span></div>
                            <div><span class="text-[10px] font-bold uppercase text-gray-400 block">Pekerjaan</span><span class="text-gray-700">{{ $values[4] ?: '-' }}</span></div>
                            <div class="sm:col-span-2"><span class="text-[10px] font-bold uppercase text-gray-400 block">Penghasilan</span><span class="text-gray-700">{{ $values[5] ?: '-' }}</span></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-800">
                Data identitas utama di atas tersinkron otomatis dari <strong>Master Siswa &amp; Dapodik</strong> sehingga selalu akurat satu sumber. Data pelengkap Buku Induk, PKL, BK, akademik, dan pas foto dikelola pada tab 2–5.
            </div>
        </section>

        {{-- FORM UTAMA BUKU INDUK (MENCAKUP TAB 2 & TAB 3 AGAR SEKALI SIMPAN AMAN) --}}
        <form method="POST" action="{{ route('buku-induk.update', $student) }}"
              x-show="tab === 'history' || tab === 'smk_ending'" x-cloak
              x-data='{ scholarships: @json($initialScholarships) }'
              class="space-y-5">
            @csrf @method('PUT')

            {{-- TAB 2: PENERIMAAN, KESEHATAN & BEASISWA --}}
            <div x-show="tab === 'history'" class="space-y-5">
                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Identitas Sampul &amp; Penerimaan Peserta Didik</h3>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <x-buku-induk.input name="additional_data[no_induk_dokumen]" label="Nomor Arsip Buku Induk" :value="data_get($book->additional_data, 'no_induk_dokumen', 'BI-' . $student->nis)" />
                        <x-buku-induk.input name="additional_data[bidang_keahlian]" label="Bidang Keahlian" :value="data_get($book->additional_data, 'bidang_keahlian', 'Teknologi Informasi')" />
                        <x-buku-induk.input name="additional_data[accepted_program]" label="Program / Konsentrasi Keahlian" :value="data_get($book->additional_data, 'accepted_program')" placeholder="Contoh: Rekayasa Perangkat Lunak" />
                        <x-buku-induk.input name="additional_data[accepted_grade]" label="Diterima di Tingkat / Kelas" :value="data_get($book->additional_data, 'accepted_grade', 'X (Sepuluh)')" />
                        <x-buku-induk.input name="admission_date" label="Tanggal Diterima" type="date" :value="$book->admission_date?->format('Y-m-d')" />
                        <x-buku-induk.input name="admission_status" label="Status Penerimaan" :value="$book->admission_status" placeholder="Peserta Didik Baru / Pindahan" />
                        <x-buku-induk.input name="previous_school" label="Asal Sekolah Sebelumnya (SMP/MTs)" :value="$book->previous_school ?: $student->dapodik?->sekolah_asal" />
                        <x-buku-induk.input name="previous_diploma_number" label="Nomor Seri Ijazah SMP/MTs" :value="$book->previous_diploma_number ?: $student->dapodik?->no_seri_ijazah" />
                        <x-buku-induk.input name="previous_diploma_date" label="Tanggal Ijazah SMP/MTs" type="date" :value="$book->previous_diploma_date?->format('Y-m-d')" />
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Data Pribadi Pelengkap &amp; Kesehatan</h3>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <x-buku-induk.input name="additional_data[citizenship]" label="Kewarganegaraan" :value="data_get($book->additional_data, 'citizenship', 'Indonesia (WNI)')" />
                        <x-buku-induk.input name="additional_data[child_status]" label="Status dalam Keluarga" :value="data_get($book->additional_data, 'child_status', 'Anak Kandung')" />
                        <x-buku-induk.input name="additional_data[daily_language]" label="Bahasa Sehari-hari" :value="data_get($book->additional_data, 'daily_language', 'Bahasa Indonesia')" />
                        <x-buku-induk.input name="additional_data[guardian_phone]" label="No. Telepon / WA Orang Tua/Wali" :value="data_get($book->additional_data, 'guardian_phone')" />
                        <x-buku-induk.input name="additional_data[parent_address]" label="Alamat Orang Tua / Wali" :value="data_get($book->additional_data, 'parent_address')" placeholder="Kosongkan jika sama dengan siswa" />
                        <x-buku-induk.input name="additional_data[hobby]" label="Kesenian / Olahraga / Hobi" :value="data_get($book->additional_data, 'hobby')" />
                        <x-buku-induk.input name="additional_data[aspiration]" label="Cita-cita" :value="data_get($book->additional_data, 'aspiration')" />
                        <label>
                            <span class="mb-1 block text-sm font-bold text-gray-700">Golongan Darah</span>
                            <select name="blood_type" class="w-full rounded-lg border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                @foreach(['' => 'Belum diketahui', 'A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O', '-' => 'Lainnya'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($book->blood_type === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="grid gap-4 md:grid-cols-3">
                        <x-buku-induk.textarea name="medical_history" label="Riwayat Penyakit / Kelainan Jasmani" :value="$book->medical_history" />
                        <x-buku-induk.textarea name="special_needs_notes" label="Kebutuhan Khusus" :value="$book->special_needs_notes ?: $student->dapodik?->kebutuhan_khusus" />
                        <x-buku-induk.textarea name="additional_data[health_notes]" label="Catatan Pemeriksaan Kesehatan" :value="data_get($book->additional_data, 'health_notes')" />
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Riwayat Beasiswa &amp; Bantuan Pendidikan</h3>
                            <p class="text-xs text-gray-500">Catat penerimaan beasiswa prestasi, yayasan, atau PIP selama bersekolah.</p>
                        </div>
                        <button type="button" @click="scholarships.push({year:'', source:'', notes:''})"
                                class="px-3 py-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold">
                            + Tambah Beasiswa
                        </button>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(sc, idx) in scholarships" :key="idx">
                            <div class="grid gap-2 md:grid-cols-[160px_1fr_1fr_36px]">
                                <input :name="`additional_data[scholarships][${idx}][year]`" x-model="sc.year" placeholder="Tahun / Kelas (mis. 2025 - XI)" class="rounded-md border-gray-300 text-sm">
                                <input :name="`additional_data[scholarships][${idx}][source]`" x-model="sc.source" placeholder="Sumber / Nama Beasiswa" class="rounded-md border-gray-300 text-sm">
                                <input :name="`additional_data[scholarships][${idx}][notes]`" x-model="sc.notes" placeholder="Keterangan" class="rounded-md border-gray-300 text-sm">
                                <button type="button" @click="scholarships.splice(idx, 1)" class="rounded-md border border-gray-300 hover:bg-rose-50 text-gray-500">×</button>
                            </div>
                        </template>
                        <p x-show="scholarships.length === 0" class="text-xs text-gray-400 italic">Belum ada catatan beasiswa tambahan.</p>
                    </div>
                </div>
            </div>

            {{-- TAB 3: PKL, PRESTASI, BK & KELULUSAN --}}
            <div x-show="tab === 'smk_ending'" class="space-y-5">
                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Praktik Kerja Lapangan (PKL / Prakerin — Khusus SMK)</h3>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <x-buku-induk.input name="additional_data[pkl_company]" label="Nama Mitra Industri (DUDI)" :value="data_get($book->additional_data, 'pkl_company', $student->penempatan?->industri?->nama_industri)" />
                        <x-buku-induk.input name="additional_data[pkl_period]" label="Periode / Lama Pelaksanaan" :value="data_get($book->additional_data, 'pkl_period', $student->penempatan?->tanggal_mulai ? ($student->penempatan->tanggal_mulai_formatted . ' s.d. ' . $student->penempatan->tanggal_selesai_formatted) : '')" placeholder="Contoh: Jan 2026 s.d. Jun 2026 (6 Bulan)" />
                        <x-buku-induk.input name="additional_data[pkl_score]" label="Nilai / Predikat PKL" :value="data_get($book->additional_data, 'pkl_score')" placeholder="Contoh: 92 (Sangat Baik)" />
                        <x-buku-induk.input name="additional_data[pkl_certificate_number]" label="Nomor Sertifikat PKL" :value="data_get($book->additional_data, 'pkl_certificate_number')" />
                        <div class="md:col-span-2">
                            <x-buku-induk.input name="additional_data[pkl_address]" label="Alamat Lokasi PKL" :value="data_get($book->additional_data, 'pkl_address', $student->penempatan?->industri?->alamat)" />
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Prestasi, Bimbingan Konseling (BK) &amp; Catatan Pembinaan</h3>
                    @if($student->prestasis->isNotEmpty())
                        <div class="rounded-lg bg-emerald-50/70 border border-emerald-200 p-3.5 text-xs space-y-1">
                            <div class="font-bold text-emerald-800">Prestasi Tercatat di SISFO (Otomatis Tampil di PDF Buku Induk):</div>
                            <ul class="list-disc pl-5 text-emerald-900">
                                @foreach($student->prestasis as $p)
                                    <li><strong>{{ $p->nama_prestasi }}</strong> ({{ $p->tanggal }}) — {{ $p->keterangan ?: '-' }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="grid gap-4 md:grid-cols-3">
                        <x-buku-induk.textarea name="additional_data[bk_notes]" label="Catatan Bimbingan & Konseling (Guru BK)" :value="data_get($book->additional_data, 'bk_notes')" />
                        <x-buku-induk.textarea name="homeroom_notes" label="Catatan Akhir Wali Kelas" :value="$book->homeroom_notes" />
                        <x-buku-induk.textarea name="additional_data[education_notes]" label="Catatan Perkembangan Pendidikan" :value="data_get($book->additional_data, 'education_notes')" />
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Mutasi, Kelulusan &amp; Penelusuran Tamatan (Tracer Study)</h3>
                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <label>
                            <span class="mb-1 block text-sm font-bold text-gray-700">Status Akhir Peserta Didik</span>
                            <select name="student_status" class="w-full rounded-lg border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                                @foreach(['aktif' => 'Aktif', 'lulus' => 'Tamat Belajar / Lulus', 'pindah' => 'Mutasi / Pindah', 'keluar' => 'Keluar'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($book->student_status === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </label>
                        <x-buku-induk.input name="graduation_date" label="Tanggal Kelulusan" type="date" :value="$book->graduation_date?->format('Y-m-d')" />
                        <x-buku-induk.input name="graduation_certificate_number" label="Nomor Seri Ijazah SMK" :value="$book->graduation_certificate_number ?: $student->transcriptDiplomaNumber?->diploma_number" />
                        <x-buku-induk.input name="transfer_date" label="Tanggal Pindah / Keluar" type="date" :value="$book->transfer_date?->format('Y-m-d')" />
                        <x-buku-induk.input name="transfer_destination" label="Pindah ke Sekolah" :value="$book->transfer_destination" />
                        <div class="md:col-span-3">
                            <x-buku-induk.input name="transfer_reason" label="Alasan Pindah / Keluar" :value="$book->transfer_reason" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4 pt-2 border-t border-gray-100">
                        <x-buku-induk.input name="additional_data[post_graduation_activity]" label="Aktivitas Setelah Tamat" :value="data_get($book->additional_data, 'post_graduation_activity')" placeholder="Kuliah / Bekerja / Wirausaha" />
                        <x-buku-induk.input name="additional_data[post_graduation_institution]" label="Nama Kampus / Perusahaan" :value="data_get($book->additional_data, 'post_graduation_institution')" />
                        <x-buku-induk.input name="additional_data[post_graduation_start_date]" label="Mulai Tahun / Tanggal" :value="data_get($book->additional_data, 'post_graduation_start_date')" />
                        <x-buku-induk.input name="additional_data[post_graduation_income]" label="Keterangan Karir / Penghasilan" :value="data_get($book->additional_data, 'post_graduation_income')" />
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200/80 px-5 py-4 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <label class="inline-flex items-center gap-2.5 text-xs font-bold text-gray-700 cursor-pointer">
                    <input type="checkbox" name="mark_complete" value="1" @checked($book->completed_at) class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                    <span>Tandai data Buku Induk peserta didik ini telah diperiksa &amp; lengkap</span>
                </label>
                <button type="submit" class="px-5 py-2.5 rounded-md bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition-colors">
                    Simpan Perubahan Buku Induk
                </button>
            </div>
        </form>

        {{-- TAB 4: AKADEMIK SEMESTER --}}
        <section x-show="tab === 'academic'" x-cloak class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200/80 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-sm font-black text-gray-900">Riwayat Capaian Akademik per Semester</h3>
                    <p class="text-xs text-gray-500">Anda dapat menarik nilai otomatis lewat tombol <strong>Sinkron Nilai &amp; PKL dari SISFO</strong> di atas atau menginput/mengedit manual per semester.</p>
                </div>
            </div>

            @foreach($book->periods as $period)
                @php
                    $gList = collect($period->grades ?? []);
                    $avg = $gList->count() > 0 ? number_format((float) $gList->avg('score'), 2) : '-';
                @endphp
                <details class="rounded-xl border border-gray-200 bg-white shadow-sm" @if($errors->has('period_id')) open @endif>
                    <summary class="cursor-pointer px-5 py-4 font-bold text-sm text-gray-800 flex items-center justify-between">
                        <span>Tahun Pelajaran {{ $period->school_year }} &bull; Semester {{ $period->semester }}</span>
                        <span class="text-xs font-semibold text-gray-500">{{ $gList->count() }} mapel &bull; Rata-rata: {{ $avg }}</span>
                    </summary>
                    <div class="border-t border-gray-100 p-5">
                        @include('pages.wali-kelas.buku-induk.partials.period-form', ['period' => $period])
                        <form method="POST" action="{{ route('buku-induk.periods.destroy', [$student, $period]) }}" class="mt-3 text-right" onsubmit="return confirm('Hapus riwayat semester ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-bold text-rose-600 hover:text-rose-800">Hapus Riwayat Semester Ini</button>
                        </form>
                    </div>
                </details>
            @endforeach

            <details class="rounded-xl border-2 border-dashed border-gray-300 bg-white p-1" {{ $book->periods->isEmpty() ? 'open' : '' }}>
                <summary class="cursor-pointer px-5 py-3.5 font-bold text-sm text-gray-800">+ Tambah Riwayat Semester Baru</summary>
                <div class="border-t border-gray-100 p-5">
                    @include('pages.wali-kelas.buku-induk.partials.period-form', ['period' => null])
                </div>
            </details>
        </section>

        {{-- TAB 5: LAMPIRAN & PAS FOTO --}}
        <section x-show="tab === 'attachments'" x-cloak>
            <div class="grid gap-6 xl:grid-cols-[minmax(300px,400px)_1fr]">
                <form method="POST" action="{{ route('buku-induk.attachments.store', $student) }}" enctype="multipart/form-data"
                      class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm space-y-4">
                    @csrf
                    <div>
                        <h3 class="text-sm font-black text-gray-900">Unggah Pas Foto &amp; Lampiran Arsip</h3>
                        <p class="mt-1 text-xs text-gray-500">Pilih jenis <strong>Pas Foto Resmi (3×4)</strong> untuk menampilkan foto resmi di Sampul Buku Induk PDF. Lampiran PDF/Gambar lain otomatis digabung ke halaman akhir PDF Buku Induk.</p>
                    </div>
                    <label class="block">
                        <span class="mb-1 block text-xs font-bold uppercase tracking-wider text-gray-600">Kategori Dokumen</span>
                        <select name="category" required class="w-full rounded-md border-gray-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                            @foreach([
                                'foto' => 'Pas Foto Resmi Buku Induk (3x4)',
                                'akta' => 'Akta Kelahiran',
                                'kartu_keluarga' => 'Kartu Keluarga (KK)',
                                'ijazah' => 'Ijazah Sebelumnya (SMP/MTs)',
                                'kesehatan' => 'Dokumen Kesehatan',
                                'prestasi' => 'Sertifikat Prestasi / PKL',
                                'mutasi' => 'Surat Mutasi / Pindah',
                                'lainnya' => 'Dokumen Lainnya',
                            ] as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <x-buku-induk.input name="title" label="Judul Dokumen" placeholder="Contoh: Pas Foto Resmi Kelas X / Akta Kelahiran" />
                    <label class="block cursor-pointer rounded-lg border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center hover:border-rose-400 hover:bg-rose-50/40 transition-colors">
                        <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9A5 5 0 1115.9 6H16a5 5 0 011 9.9M12 12v9m0-9-3 3m3-3 3 3"/></svg>
                        <span class="mt-2 block text-xs font-bold text-gray-700">Pilih berkas (JPG / PNG / PDF, maks. 10 MB)</span>
                        <input type="file" name="files[]" multiple required accept=".pdf,.jpg,.jpeg,.png,.webp" class="sr-only">
                    </label>
                    <button class="w-full rounded-md bg-rose-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-rose-700 shadow-sm transition-colors">
                        Unggah ke Arsip Buku Induk
                    </button>
                </form>

                <div class="bg-white rounded-xl border border-gray-200/80 p-6 shadow-sm">
                    <h3 class="text-sm font-black text-gray-900 border-b border-gray-100 pb-3">Dokumen Arsip Tersimpan ({{ $book->attachments->count() }})</h3>
                    <div class="mt-3 divide-y divide-gray-100">
                        @forelse($book->attachments as $attachment)
                            <div class="flex items-center gap-3 py-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-black uppercase text-slate-700">
                                    {{ pathinfo($attachment->original_name, PATHINFO_EXTENSION) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="truncate text-xs font-bold text-gray-900">{{ $attachment->title }}</p>
                                        <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-600 text-[10px] font-bold uppercase">{{ str_replace('_', ' ', $attachment->category) }}</span>
                                    </div>
                                    <p class="truncate text-[11px] text-gray-500">{{ $attachment->original_name }} &bull; {{ number_format($attachment->file_size / 1024, 0) }} KB</p>
                                </div>
                                <a href="{{ route('buku-induk.attachments.download', [$student, $attachment]) }}" title="Unduh Berkas"
                                   class="px-2.5 py-1.5 rounded-md border border-gray-200 hover:bg-gray-50 text-xs font-semibold text-gray-700">Unduh</a>
                                <form method="POST" action="{{ route('buku-induk.attachments.destroy', [$student, $attachment]) }}" onsubmit="return confirm('Hapus berkas lampiran ini?')">
                                    @csrf @method('DELETE')
                                    <button title="Hapus" class="px-2.5 py-1.5 rounded-md border border-rose-200 hover:bg-rose-50 text-xs font-semibold text-rose-600">Hapus</button>
                                </form>
                            </div>
                        @empty
                            <p class="py-12 text-center text-xs text-gray-400">Belum ada pas foto atau berkas lampiran yang diunggah.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
