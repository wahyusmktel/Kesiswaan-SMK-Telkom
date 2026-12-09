<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs text-gray-500 mb-1">
                    <a href="{{ route('osis.pilketos.kandidat.index') }}" class="hover:text-rose-600 transition-colors">Kandidat Paslon</a>
                    <span>/</span>
                    <span class="text-gray-800 font-semibold">Daftarkan Paslon Baru</span>
                </div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Daftarkan Pasangan Calon Baru</h2>
            </div>
            <a href="{{ route('osis.pilketos.kandidat.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-bold transition-colors">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6 w-full">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-8">
                <form action="{{ route('osis.pilketos.kandidat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Nomor Urut -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nomor Urut Paslon *</label>
                            <input type="number" name="nomor_urut" value="{{ old('nomor_urut', $nextNumber) }}" min="1" required class="w-full px-4 py-3 rounded-2xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-200 text-lg font-bold">
                            @error('nomor_urut')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tagline / Slogan Paslon</label>
                            <input type="text" name="tagline" value="{{ old('tagline') }}" placeholder="Contoh: Bergerak Bersama Membawa Perubahan" class="w-full px-4 py-3 rounded-2xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-200 text-sm">
                            @error('tagline')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                            Data Calon Ketua OSIS
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2" x-data="searchableStudentSelect({
                                students: studentOptions,
                                initialId: @js(old('ketua_siswa_id', '')),
                                targetPrefix: 'ketua'
                            })">
                                <label class="block text-xs font-bold text-gray-600 mb-1">Pilih dari Database Siswa (Otomatis Isi)</label>
                                <input type="hidden" name="ketua_siswa_id" :value="selectedId">
                                <div class="relative" @click.away="open = false">
                                    <button type="button" @click="toggle()"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-xs text-left flex items-center justify-between gap-2 focus:outline-none focus:border-rose-500 focus:ring focus:ring-rose-200">
                                        <span class="truncate" :class="selectedId ? 'text-gray-800 font-semibold' : 'text-gray-500'" x-text="selectedLabel || '-- Pilih Siswa atau Isi Manual di Bawah --'"></span>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span x-show="selectedId" @click.stop="clear()" title="Hapus pilihan" class="text-gray-400 hover:text-rose-600 p-0.5 rounded">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </div>
                                    </button>

                                    <div x-show="open" x-transition.opacity.duration.100ms x-cloak
                                        class="absolute z-30 mt-1.5 w-full bg-white rounded-xl border border-gray-200 shadow-xl overflow-hidden">
                                        <div class="p-2 border-b border-gray-100 bg-gray-50">
                                            <div class="relative">
                                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                <input x-ref="searchInput" type="text" x-model="search" placeholder="Cari nama siswa, NIS, atau kelas..."
                                                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-gray-200 bg-white text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                                            </div>
                                        </div>
                                        <div class="max-h-60 overflow-y-auto divide-y divide-gray-50">
                                            <template x-if="filtered.length === 0">
                                                <div class="px-4 py-3 text-xs text-gray-400 text-center">Siswa tidak ditemukan</div>
                                            </template>
                                            <template x-for="item in filtered" :key="item.id">
                                                <button type="button" @click="choose(item)"
                                                    class="w-full px-4 py-2.5 text-left text-xs hover:bg-rose-50 flex items-center justify-between gap-2 transition-colors"
                                                    :class="String(selectedId) === String(item.id) ? 'bg-rose-50 text-rose-700 font-bold' : 'text-gray-700'">
                                                    <span class="truncate" x-text="item.label"></span>
                                                    <span x-show="String(selectedId) === String(item.id)" class="text-rose-600 shrink-0 text-[10px] font-bold">Dipilih</span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap Ketua *</label>
                                <input type="text" id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua') }}" required class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                                @error('nama_ketua')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1">NIS Ketua</label>
                                    <input type="text" id="nis_ketua" name="nis_ketua" value="{{ old('nis_ketua') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1">Kelas Ketua</label>
                                    <input type="text" id="kelas_ketua" name="kelas_ketua" value="{{ old('kelas_ketua') }}" placeholder="Contoh: XI RPL 1" class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Data Calon Wakil Ketua OSIS (Opsional)
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2" x-data="searchableStudentSelect({
                                students: studentOptions,
                                initialId: @js(old('wakil_siswa_id', '')),
                                targetPrefix: 'wakil'
                            })">
                                <label class="block text-xs font-bold text-gray-600 mb-1">Pilih dari Database Siswa (Otomatis Isi)</label>
                                <input type="hidden" name="wakil_siswa_id" :value="selectedId">
                                <div class="relative" @click.away="open = false">
                                    <button type="button" @click="toggle()"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white text-xs text-left flex items-center justify-between gap-2 focus:outline-none focus:border-rose-500 focus:ring focus:ring-rose-200">
                                        <span class="truncate" :class="selectedId ? 'text-gray-800 font-semibold' : 'text-gray-500'" x-text="selectedLabel || '-- Pilih Siswa atau Isi Manual di Bawah --'"></span>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <span x-show="selectedId" @click.stop="clear()" title="Hapus pilihan" class="text-gray-400 hover:text-rose-600 p-0.5 rounded">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </span>
                                            <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </div>
                                    </button>

                                    <div x-show="open" x-transition.opacity.duration.100ms x-cloak
                                        class="absolute z-30 mt-1.5 w-full bg-white rounded-xl border border-gray-200 shadow-xl overflow-hidden">
                                        <div class="p-2 border-b border-gray-100 bg-gray-50">
                                            <div class="relative">
                                                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                <input x-ref="searchInput" type="text" x-model="search" placeholder="Cari nama siswa, NIS, atau kelas..."
                                                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-gray-200 bg-white text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                                            </div>
                                        </div>
                                        <div class="max-h-60 overflow-y-auto divide-y divide-gray-50">
                                            <template x-if="filtered.length === 0">
                                                <div class="px-4 py-3 text-xs text-gray-400 text-center">Siswa tidak ditemukan</div>
                                            </template>
                                            <template x-for="item in filtered" :key="item.id">
                                                <button type="button" @click="choose(item)"
                                                    class="w-full px-4 py-2.5 text-left text-xs hover:bg-rose-50 flex items-center justify-between gap-2 transition-colors"
                                                    :class="String(selectedId) === String(item.id) ? 'bg-rose-50 text-rose-700 font-bold' : 'text-gray-700'">
                                                    <span class="truncate" x-text="item.label"></span>
                                                    <span x-show="String(selectedId) === String(item.id)" class="text-rose-600 shrink-0 text-[10px] font-bold">Dipilih</span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1">Nama Lengkap Wakil</label>
                                <input type="text" id="nama_wakil" name="nama_wakil" value="{{ old('nama_wakil') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1">NIS Wakil</label>
                                    <input type="text" id="nis_wakil" name="nis_wakil" value="{{ old('nis_wakil') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1">Kelas Wakil</label>
                                    <input type="text" id="kelas_wakil" name="kelas_wakil" value="{{ old('kelas_wakil') }}" placeholder="Contoh: X TKJ 2" class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6 space-y-4">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            Visi, Misi &amp; Program Kerja
                        </h3>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Visi Paslon *</label>
                            <textarea name="visi" rows="3" required class="w-full px-4 py-3 rounded-2xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-200 text-xs" placeholder="Tuliskan visi paslon...">{{ old('visi') }}</textarea>
                            @error('visi')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Misi Paslon * (Gunakan enter / baris baru per poin)</label>
                            <textarea name="misi" rows="4" required class="w-full px-4 py-3 rounded-2xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-200 text-xs" placeholder="1. Meningkatkan kedisiplinan&#10;2. Menumbuhkan kreativitas siswa...">{{ old('misi') }}</textarea>
                            @error('misi')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Program Kerja Unggulan (Opsional)</label>
                            <textarea name="program_unggulan" rows="3" class="w-full px-4 py-3 rounded-2xl border-gray-200 focus:border-rose-500 focus:ring focus:ring-rose-200 text-xs" placeholder="Contoh: Telkom Innovation Fair, Stella Cup, Jum'at Bersih...">{{ old('program_unggulan') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Link Video Kampanye / Debat (YouTube URL)</label>
                            <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-4 py-2.5 rounded-xl border-gray-200 text-xs">
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Foto Pasangan Calon &amp; Personal
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Berdua Paslon (Surat Suara)</label>
                                <input type="file" name="foto_paslon" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100">
                                <p class="text-[10px] text-gray-400 mt-1">Disarankan rasio 1:1 atau 3:4 (Maks 3MB)</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Ketua Saja</label>
                                <input type="file" name="foto_ketua" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Wakil Saja</label>
                                <input type="file" name="foto_wakil" accept="image/*" class="w-full text-xs text-gray-500 file:mr-2 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                        <a href="{{ route('osis.pilketos.kandidat.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-500/20 transition-all">
                            Simpan Paslon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $studentOptions = $students->map(function ($s) {
            $kelas = $s->rombels->first()?->kelas?->nama_kelas ?? '';
            return [
                'id' => $s->id,
                'nama' => $s->nama_lengkap,
                'nis' => $s->nis ?? '',
                'kelas' => $kelas,
                'label' => ($s->nis ?? '-') . ' - ' . $s->nama_lengkap . ' (' . ($kelas ?: 'Kelas -') . ')',
            ];
        })->values();
    @endphp

    <script>
        const studentOptions = @js($studentOptions);

        function searchableStudentSelect({ students, initialId, targetPrefix }) {
            return {
                open: false,
                search: '',
                selectedId: initialId ? String(initialId) : '',
                selectedLabel: '',
                init() {
                    if (this.selectedId) {
                        const found = students.find(s => String(s.id) === this.selectedId);
                        if (found) this.selectedLabel = found.label;
                    }
                },
                get filtered() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return students.slice(0, 80);
                    return students.filter(s =>
                        s.nama.toLowerCase().includes(q) ||
                        s.nis.toLowerCase().includes(q) ||
                        s.kelas.toLowerCase().includes(q)
                    ).slice(0, 80);
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.$nextTick(() => this.$refs.searchInput?.focus());
                    }
                },
                choose(item) {
                    this.selectedId = String(item.id);
                    this.selectedLabel = item.label;
                    this.open = false;
                    this.search = '';
                    document.getElementById('nama_' + targetPrefix).value = item.nama || '';
                    document.getElementById('nis_' + targetPrefix).value = item.nis || '';
                    document.getElementById('kelas_' + targetPrefix).value = item.kelas || '';
                },
                clear() {
                    this.selectedId = '';
                    this.selectedLabel = '';
                    this.search = '';
                }
            };
        }
    </script>
</x-app-layout>
