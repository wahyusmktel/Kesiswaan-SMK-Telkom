<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    Sinkronisasi &amp; Hasil Ujian CBT
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Tarik data hasil ujian dan butir soal dari server CBT ke database Sisfo agar dapat diunduh Guru Kelas kapan saja.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Terakhir Ditarik:
                    <span id="global-last-sync" class="font-bold">
                        {{ $setting->last_synced_at ? $setting->last_synced_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') . ' WIB' : 'Belum pernah ditarik' }}
                    </span>
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6" x-data="cbtSyncManager()">

            {{-- KPI Strip --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Mapel Tersimpan di Sisfo</div>
                        <div class="text-2xl font-black text-indigo-600 mt-1" x-text="storedQuizCount">{{ $totalQuizzes }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Record Jawaban Siswa</div>
                        <div class="text-2xl font-black text-emerald-600 mt-1">{{ number_format($totalResults) }}</div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Penarik Data Terakhir</div>
                        <div class="text-sm font-bold text-gray-800 mt-1">
                            {{ $setting->lastSyncedByUser?->name ?? '-' }}
                        </div>
                        <div class="text-[11px] text-gray-400">
                            {{ $setting->last_synced_at ? $setting->last_synced_at->timezone('Asia/Jakarta')->diffForHumans() : 'Belum ada riwayat' }}
                        </div>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
            </div>

            {{-- Card Koneksi & Tarik Data Server CBT --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-slate-900 to-indigo-900 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="font-bold text-base">Koneksi Server CBT &amp; Penarikan Data</h3>
                        <p class="text-xs text-indigo-200">Masukkan IP / alamat server CBT yang sedang aktif sebelum menarik atau memperbarui data hasil ujian.</p>
                    </div>
                    <template x-if="connected">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-200 text-xs font-semibold border border-emerald-400/30">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            Terhubung ke CBT
                        </span>
                    </template>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                IP / Host Server Ujian CBT
                            </label>
                            <input type="text" x-model="serverHost" placeholder="Contoh: 11.217.55.50 atau http://8.219.141.174:8080"
                                class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <p class="text-[11px] text-gray-400 mt-1">Bisa isi IP saja (mis. <code>11.217.55.50</code>) atau URL lengkap ke folder <code>/cbtadmin</code>.</p>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                                API Key CBT
                            </label>
                            <div class="relative" x-data="{ showKey: false }">
                                <input :type="showKey ? 'text' : 'password'" x-model="apiKey" placeholder="Kosongkan untuk pakai key tersimpan"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pr-16">
                                <button type="button" @click="showKey = !showKey"
                                    class="absolute inset-y-0 right-2 px-2 text-xs font-semibold text-indigo-600 hover:text-indigo-800"
                                    x-text="showKey ? 'Tutup' : 'Lihat'"></button>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-1">Otomatis tersimpan terenkripsi setelah tes koneksi berhasil.</p>
                        </div>
                        <div class="md:col-span-3">
                            <button type="button" @click="connectAndLoadCatalog()" :disabled="loadingCatalog || syncing"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-sm transition">
                                <svg x-show="loadingCatalog" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                <span x-text="loadingCatalog ? 'Menghubungkan...' : 'Hubungkan & Muat Ujian'"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Status message --}}
                    <div x-show="statusMessage" x-cloak
                        :class="statusError ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700'"
                        class="p-3.5 rounded-xl border text-xs font-medium flex items-center justify-between gap-3">
                        <span x-text="statusMessage"></span>
                        <span x-show="normalizedUrl" class="text-[11px] opacity-75 font-mono" x-text="normalizedUrl"></span>
                    </div>

                    {{-- Catalog fetched from CBT server --}}
                    <div x-show="connected" x-cloak class="border-t border-gray-100 pt-5 space-y-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-gray-500 mb-1">Filter Kategori di CBT</label>
                                    <select x-model="remoteCategoryId" class="rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">-- Semua Kategori (<span x-text="remoteQuizzes.length"></span> Mapel) --</option>
                                        <template x-for="cat in remoteCategories" :key="cat.id">
                                            <option :value="cat.id" x-text="cat.name + ' (' + cat.quiz_count + ' mapel)'"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold uppercase text-gray-500 mb-1">Cari Mapel CBT</label>
                                    <input type="text" x-model="remoteSearch" placeholder="Ketik nama mapel..." class="rounded-xl border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" @click="syncFilteredQuizzes()" :disabled="syncing || filteredRemoteQuizzes.length === 0"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-sm transition">
                                    <svg x-show="syncing" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <span x-text="syncing ? 'Menarik Data (' + syncDone + '/' + syncTotal + ')...' : 'Tarik / Perbarui Semua (' + filteredRemoteQuizzes.length + ' Mapel)'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div x-show="syncing || syncLog.length > 0" x-cloak class="bg-slate-50 rounded-xl p-4 border border-slate-200 space-y-2">
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                                <span x-text="syncCurrentLabel"></span>
                                <span x-text="syncDone + ' / ' + syncTotal + ' (' + syncPercent + '%)'"></span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 transition-all duration-200" :style="'width:' + syncPercent + '%'"></div>
                            </div>
                        </div>

                        {{-- Remote Quiz Preview Table --}}
                        <div class="overflow-x-auto border border-gray-200 rounded-xl max-h-96 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-xs">
                                <thead class="bg-gray-50 sticky top-0 z-10">
                                    <tr>
                                        <th class="px-3 py-2.5 text-left font-bold text-gray-600 uppercase">Kategori</th>
                                        <th class="px-3 py-2.5 text-left font-bold text-gray-600 uppercase">Mata Pelajaran</th>
                                        <th class="px-3 py-2.5 text-center font-bold text-gray-600 uppercase">Soal</th>
                                        <th class="px-3 py-2.5 text-center font-bold text-gray-600 uppercase">Selesai di CBT</th>
                                        <th class="px-3 py-2.5 text-center font-bold text-gray-600 uppercase">Terakhir Ditarik ke Sisfo</th>
                                        <th class="px-3 py-2.5 text-center font-bold text-gray-600 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 bg-white">
                                    <template x-for="qz in filteredRemoteQuizzes" :key="qz.quiz_id">
                                        <tr class="hover:bg-indigo-50/40">
                                            <td class="px-3 py-2 text-gray-600" x-text="qz.category_name"></td>
                                            <td class="px-3 py-2">
                                                <div class="font-bold text-gray-800" x-text="qz.fullname"></div>
                                                <div class="text-[11px] text-gray-400 font-mono" x-text="qz.shortname + ' (Quiz #' + qz.quiz_id + ')'"></div>
                                            </td>
                                            <td class="px-3 py-2 text-center font-semibold" x-text="qz.question_count"></td>
                                            <td class="px-3 py-2 text-center">
                                                <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-bold" x-text="qz.finished_count"></span>
                                            </td>
                                            <td class="px-3 py-2 text-center">
                                                <template x-if="qz.local_synced_at">
                                                    <span class="inline-flex flex-col items-center">
                                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold" x-text="qz.local_synced_at"></span>
                                                        <span class="text-[10px] text-gray-400" x-text="'(' + (qz.local_finished_count ?? 0) + ' selesai)'"></span>
                                                    </span>
                                                </template>
                                                <template x-if="!qz.local_synced_at">
                                                    <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold">Belum Ditarik</span>
                                                </template>
                                            </td>
                                            <td class="px-3 py-2 text-center">
                                                <button type="button" @click="syncSingleQuiz(qz)" :disabled="syncing || qz._syncing"
                                                    class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition disabled:opacity-50"
                                                    x-text="qz._syncing ? 'Menarik...' : (qz.local_synced_at ? 'Perbarui' : 'Tarik')"></button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card Data Hasil Ujian Tersimpan di Sisfo --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-gray-800 text-base">Data Ujian Tersimpan di Database Sisfo</h3>
                        <p class="text-xs text-gray-500">Data di bawah ini sudah tersimpan lokal dan tetap bisa diunduh oleh Guru Kelas meskipun server CBT dimatikan.</p>
                    </div>
                    <form method="GET" action="{{ route('kurikulum.cbt-hasil.index') }}" class="flex flex-wrap items-center gap-2">
                        <select name="category_id" onchange="this.form.submit()" class="rounded-xl border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mapel..." class="rounded-xl border-gray-300 text-xs focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded-xl text-xs font-bold hover:bg-gray-900">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-xs">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-600 uppercase">Kategori</th>
                                <th class="px-4 py-3 text-left font-bold text-gray-600 uppercase">Mata Pelajaran</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Soal</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Peserta (Selesai / Total)</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Waktu Tarik Terakhir</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-600 uppercase">Unduh Excel</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($quizzes as $qz)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-600 font-medium">{{ $qz->category?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-gray-900">{{ $qz->fullname }}</div>
                                        <div class="text-[11px] text-gray-400 font-mono">{{ $qz->shortname }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-gray-700">{{ $qz->question_count }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold">
                                            {{ $qz->finished_count }} / {{ $qz->enrolled_count }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($qz->last_synced_at)
                                            <div class="font-semibold text-gray-700">{{ $qz->last_synced_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB</div>
                                            <div class="text-[10px] text-gray-400">oleh {{ $qz->lastSyncedByUser?->name ?? 'Sistem' }}</div>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('kurikulum.cbt-hasil.export-nilai', $qz) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition">
                                                Nilai
                                            </a>
                                            <a href="{{ route('kurikulum.cbt-hasil.export-analisis', $qz) }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
                                                Analisis Butir
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada data hasil ujian CBT yang ditarik ke Sisfo. Masukkan IP server CBT di atas lalu klik <strong>Hubungkan &amp; Muat Ujian</strong>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cbtSyncManager() {
            return {
                serverHost: @json($setting->server_host ?? '11.217.55.50'),
                apiKey: @json($setting->api_key ?: \App\Models\CbtSyncSetting::DEFAULT_API_KEY),
                normalizedUrl: '',
                connected: false,
                loadingCatalog: false,
                statusMessage: '',
                statusError: false,
                remoteCategories: [],
                remoteQuizzes: [],
                remoteCategoryId: '',
                remoteSearch: '',
                storedQuizCount: {{ (int) $totalQuizzes }},
                syncing: false,
                syncDone: 0,
                syncTotal: 0,
                syncCurrentLabel: '',
                syncLog: [],

                get syncPercent() {
                    return this.syncTotal > 0 ? Math.round((this.syncDone / this.syncTotal) * 100) : 0;
                },

                get filteredRemoteQuizzes() {
                    return this.remoteQuizzes.filter((qz) => {
                        if (this.remoteCategoryId && String(qz.category_id) !== String(this.remoteCategoryId)) {
                            return false;
                        }
                        if (this.remoteSearch.trim() !== '') {
                            const s = this.remoteSearch.trim().toLowerCase();
                            return (qz.fullname || '').toLowerCase().includes(s) || (qz.shortname || '').toLowerCase().includes(s);
                        }
                        return true;
                    });
                },

                async connectAndLoadCatalog() {
                    this.loadingCatalog = true;
                    this.statusMessage = '';
                    this.statusError = false;
                    try {
                        const res = await fetch(@json(route('kurikulum.cbt-hasil.test-connection')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token()),
                            },
                            body: JSON.stringify({
                                server_host: this.serverHost,
                                api_key: this.apiKey,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            throw new Error(data.message || 'Gagal terhubung ke server CBT.');
                        }
                        this.connected = true;
                        this.normalizedUrl = data.normalized_url;
                        this.remoteCategories = data.categories || [];
                        this.remoteQuizzes = (data.quizzes || []).map(q => ({ ...q, _syncing: false }));
                        this.statusMessage = `Terhubung! Ditemukan ${this.remoteQuizzes.length} mapel ujian (${data.ping.finished_attempts} total attempt selesai).`;
                    } catch (err) {
                        this.connected = false;
                        this.statusError = true;
                        this.statusMessage = err.message || 'Tidak dapat menjangkau server CBT.';
                    } finally {
                        this.loadingCatalog = false;
                    }
                },

                async syncSingleQuiz(qz) {
                    qz._syncing = true;
                    try {
                        const res = await fetch(@json(route('kurikulum.cbt-hasil.sync-quiz')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': @json(csrf_token()),
                            },
                            body: JSON.stringify({
                                moodle_quiz_id: qz.quiz_id,
                                server_host: this.serverHost,
                                api_key: this.apiKey,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            throw new Error(data.message || 'Gagal sinkronisasi mapel.');
                        }
                        qz.local_synced_at = data.quiz.last_synced_at;
                        qz.local_finished_count = data.quiz.finished_count;
                        document.getElementById('global-last-sync').textContent = data.quiz.last_synced_at + ' WIB';
                        this.statusError = false;
                        this.statusMessage = `Berhasil memperbarui "${data.quiz.fullname}" (${data.quiz.finished_count}/${data.quiz.enrolled_count} selesai).`;
                    } catch (err) {
                        this.statusError = true;
                        this.statusMessage = `Gagal menarik "${qz.fullname}": ${err.message}`;
                    } finally {
                        qz._syncing = false;
                    }
                },

                async syncFilteredQuizzes() {
                    const targets = [...this.filteredRemoteQuizzes];
                    if (targets.length === 0) return;

                    this.syncing = true;
                    this.syncDone = 0;
                    this.syncTotal = targets.length;
                    this.syncLog = [];
                    this.statusError = false;
                    let failCount = 0;

                    for (const qz of targets) {
                        this.syncCurrentLabel = `Menarik ${qz.fullname}...`;
                        qz._syncing = true;
                        try {
                            const res = await fetch(@json(route('kurikulum.cbt-hasil.sync-quiz')), {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': @json(csrf_token()),
                                },
                                body: JSON.stringify({
                                    moodle_quiz_id: qz.quiz_id,
                                    server_host: this.serverHost,
                                    api_key: this.apiKey,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.ok) {
                                throw new Error(data.message || 'Error');
                            }
                            qz.local_synced_at = data.quiz.last_synced_at;
                            qz.local_finished_count = data.quiz.finished_count;
                            document.getElementById('global-last-sync').textContent = data.quiz.last_synced_at + ' WIB';
                            this.syncLog.push({ ok: true, name: qz.fullname });
                        } catch (err) {
                            failCount++;
                            this.syncLog.push({ ok: false, name: qz.fullname, msg: err.message });
                        } finally {
                            qz._syncing = false;
                            this.syncDone++;
                        }
                    }

                    this.syncCurrentLabel = failCount === 0
                        ? `Selesai menarik ${this.syncTotal} mapel ujian! Memuat ulang tabel...`
                        : `Selesai dengan ${failCount} gagal dari ${this.syncTotal} mapel.`;
                    this.syncing = false;

                    if (failCount === 0) {
                        setTimeout(() => window.location.reload(), 900);
                    }
                }
            };
        }
    </script>
</x-app-layout>
