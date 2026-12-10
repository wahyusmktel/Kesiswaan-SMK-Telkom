<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bilik Online Pilketos - {{ $appSetting?->nama_sekolah ?? 'SMK Telkom Lampung' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            color: #f8fafc;
        }

        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-gradient-to-br from-slate-950 via-slate-900 to-rose-950/40"
    x-data="onlineVotingApp()">

    <!-- Header -->
    <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-600 to-rose-700 flex items-center justify-center font-outfit font-black text-white text-sm shadow-lg shadow-rose-600/30">
                    OSIS
                </div>
                <div>
                    <div class="font-outfit font-black text-sm sm:text-base text-white leading-tight">
                        E-VOTING BILIK ONLINE
                    </div>
                    <div class="text-[11px] text-slate-400">
                        {{ $pilketos?->nama_periode ?? 'Pemilihan Ketua & Wakil Ketua OSIS' }}
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if ($onlineAvailable)
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[11px] font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Bilik Online Aktif
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-[11px] font-bold">
                        Bilik Online Ditutup
                    </span>
                @endif
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        @if (!$onlineAvailable)
            <div
                class="w-full max-w-md bg-slate-900/80 border border-white/10 rounded-3xl p-8 text-center space-y-4 shadow-2xl">
                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="font-outfit font-black text-2xl text-white">Bilik Online Sedang Ditutup</h1>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Akses pemilihan mandiri dari rumah hanya dibuka sesuai jadwal yang ditentukan oleh Panitia Pilketos
                    SMK Telkom Lampung.
                </p>
                <a href="{{ route('public.osis.index') }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-bold text-white transition">
                    Lihat Info Pilketos
                </a>
            </div>
        @else
            <!-- STEP 1: VERIFIKASI IDENTITAS -->
            <div x-show="step === 'verify'" x-cloak
                class="w-full max-w-md bg-slate-900/85 border border-white/10 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
                <div class="text-center space-y-2">
                    <span
                        class="inline-block px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-300 text-[10px] font-bold uppercase tracking-widest">
                        Verifikasi Pemilih Mandiri
                    </span>
                    <h1 class="font-outfit font-black text-2xl text-white">Masuk ke Bilik Online</h1>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Khusus pemilih (Siswa, Guru, atau Pegawai) yang belum memilih di sekolah. Masukkan <strong>Kode Akses</strong>
                        beserta <strong>NIS / NIP / ID</strong> Anda.
                    </p>
                </div>

                <div x-show="errorMsg" x-cloak
                    class="p-3.5 rounded-2xl bg-rose-500/15 border border-rose-500/40 text-rose-200 text-xs font-semibold text-center"
                    x-text="errorMsg"></div>

                <form @submit.prevent="verifyVoter()" class="space-y-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                            1. Kode Akses Bilik Online
                        </label>
                        <input type="text" x-model="form.kode_akses" required maxlength="20"
                            placeholder="Contoh: TELKOM"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/90 border border-white/15 text-white font-mono text-center text-base uppercase tracking-widest focus:border-rose-500 focus:ring-2 focus:ring-rose-500/30">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                            2. NIS / NIP / ID Pemilih
                        </label>
                        <input type="text" x-model="form.nis" required
                            placeholder="Masukkan NIS (Siswa) atau NIP / Kode / ID (Guru & Pegawai)"
                            class="w-full px-4 py-3 rounded-xl bg-slate-950/90 border border-white/15 text-white font-mono text-sm focus:border-rose-500 focus:ring-2 focus:ring-rose-500/30">
                    </div>

                    <button type="submit" :disabled="loading"
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-rose-600 to-rose-700 hover:brightness-110 text-white font-bold text-xs uppercase tracking-wider shadow-lg shadow-rose-600/30 transition disabled:opacity-50">
                        <span x-show="!loading">Verifikasi &amp; Buka Surat Suara</span>
                        <span x-show="loading">Memeriksa Data...</span>
                    </button>
                </form>

                <div class="pt-3 border-t border-white/10 text-[11px] text-slate-500 text-center space-y-1">
                    {{-- <div>Dilindungi sistem anti-bruteforce &amp; kunci suara 1x pilih (LUBER JURDIL).</div> --}}
                    <div>Osis SMK Telkom Lampung</div>
                </div>
            </div>

            <!-- STEP 2: SURAT SUARA DIGITAL -->
            <div x-show="step === 'voting'" x-cloak class="w-full max-w-5xl space-y-6">
                <div
                    class="bg-slate-900/85 border border-rose-500/30 rounded-3xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
                    <div class="flex items-center gap-4">
                        <img :src="voter.foto" :alt="voter.nama"
                            class="w-14 h-14 rounded-2xl object-cover border-2 border-rose-500/40">
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-400">Pemilih
                                Terverifikasi &bull; Bilik Online</div>
                            <div class="font-outfit font-black text-lg text-white" x-text="voter.nama"></div>
                            <div class="text-xs text-slate-400 font-mono"
                                x-text="'NIS: ' + voter.nis + ' • Kelas: ' + voter.kelas"></div>
                        </div>
                    </div>
                    <div
                        class="text-xs text-amber-300 bg-amber-500/10 border border-amber-500/20 px-3.5 py-2 rounded-xl font-semibold">
                        Klik tombol Pilih pada salah satu Paslon di bawah ini
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <template x-for="k in kandidats" :key="k.id">
                        <div
                            class="bg-slate-900/85 border border-white/10 hover:border-rose-500/60 rounded-3xl overflow-hidden flex flex-col shadow-xl transition-all">
                            <div class="relative aspect-[4/3] bg-slate-950">
                                <img :src="k.foto_paslon || k.foto_ketua" :alt="'Paslon ' + k.nomor_urut"
                                    class="w-full h-full object-cover">
                                <div
                                    class="absolute top-3 left-3 w-11 h-11 rounded-2xl bg-rose-600 text-white font-outfit font-black text-xl flex items-center justify-center shadow-lg">
                                    <span x-text="k.nomor_urut"></span>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-1.5">
                                    <div class="font-outfit font-black text-base text-white leading-snug">
                                        <span x-text="k.nama_ketua"></span>
                                        <template x-if="k.nama_wakil">
                                            <span> &amp; <span x-text="k.nama_wakil"></span></span>
                                        </template>
                                    </div>
                                    <div class="text-[11px] text-slate-400 font-mono"
                                        x-text="k.kelas_ketua + (k.kelas_wakil ? ' • ' + k.kelas_wakil : '')"></div>
                                    <p x-show="k.tagline" class="text-xs text-rose-300 italic pt-1"
                                        x-text="'&ldquo;' + k.tagline + '&rdquo;'"></p>
                                    <div class="pt-2 text-xs text-slate-300 line-clamp-3" x-text="k.visi"></div>
                                </div>

                                <button type="button" @click="confirmPick(k)"
                                    class="w-full py-3 rounded-xl bg-gradient-to-r from-rose-600 to-rose-700 hover:brightness-110 text-white font-bold text-xs uppercase tracking-wider shadow-md transition">
                                    Pilih Paslon <span x-text="k.nomor_urut"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- STEP 3: SUKSES -->
            <div x-show="step === 'success'" x-cloak
                class="w-full max-w-md bg-slate-900/90 border border-emerald-500/30 rounded-3xl p-8 text-center space-y-4 shadow-2xl">
                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center text-emerald-400">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="font-outfit font-black text-2xl text-white">Suara Sah Tercatat!</h2>
                <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                    Terima kasih <strong x-text="voter.nama"></strong>, hak suara Anda telah berhasil direkam secara
                    rahasia melalui <strong>Bilik Online</strong>.
                </p>
                <div class="pt-2">
                    <a href="{{ route('public.osis.live-count') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                        Lihat Live Count / Info OSIS
                    </a>
                </div>
            </div>
        @endif
    </main>

    <!-- Modal Konfirmasi Pilihan -->
    <div x-show="confirmModal" x-cloak
        class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div
            class="bg-slate-900 border border-white/15 rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl">
            <div class="text-xs font-bold uppercase tracking-widest text-rose-400">Konfirmasi Pilihan Anda</div>
            <div class="font-outfit font-black text-xl text-white">
                Paslon Nomor <span x-text="selectedCandidate?.nomor_urut"></span>
            </div>
            <div class="text-sm text-slate-300 font-semibold"
                x-text="selectedCandidate?.nama_ketua + (selectedCandidate?.nama_wakil ? ' & ' + selectedCandidate?.nama_wakil : '')">
            </div>
            <p class="text-xs text-slate-400">Pilihan yang sudah dikirim tidak dapat diubah kembali.</p>

            <div x-show="submitError" x-cloak
                class="p-2.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-200 text-xs"
                x-text="submitError"></div>

            <div class="flex items-center gap-2 pt-2">
                <button type="button" @click="confirmModal = false" :disabled="submitting"
                    class="flex-1 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-bold text-slate-200">
                    Kembali
                </button>
                <button type="button" @click="submitVote()" :disabled="submitting"
                    class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white disabled:opacity-50">
                    <span x-show="!submitting">Ya, Kirim Suara</span>
                    <span x-show="submitting">Mengirim...</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function onlineVotingApp() {
            return {
                step: 'verify',
                loading: false,
                errorMsg: '',
                form: {
                    kode_akses: '',
                    nis: ''
                },
                sessionToken: '',
                voter: {
                    id: null,
                    nama: '',
                    nis: '',
                    kelas: '',
                    foto: ''
                },
                kandidats: @js($kandidats),
                selectedCandidate: null,
                confirmModal: false,
                submitting: false,
                submitError: '',

                async verifyVoter() {
                    this.loading = true;
                    this.errorMsg = '';
                    try {
                        const res = await fetch(@js(route('pilketos.online.verify')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        });
                        const data = await res.json();
                        this.loading = false;
                        if (res.ok && data.status === 'success') {
                            this.sessionToken = data.session_token;
                            this.voter = data.voter;
                            this.step = 'voting';
                        } else {
                            this.errorMsg = data.message || 'Verifikasi gagal.';
                        }
                    } catch (e) {
                        this.loading = false;
                        this.errorMsg = 'Gagal terhubung ke server. Periksa koneksi internet Anda.';
                    }
                },

                confirmPick(k) {
                    this.selectedCandidate = k;
                    this.submitError = '';
                    this.confirmModal = true;
                },

                async submitVote() {
                    if (!this.selectedCandidate || !this.voter.id) return;
                    this.submitting = true;
                    this.submitError = '';
                    try {
                        const res = await fetch(@js(route('pilketos.online.submit')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                session_token: this.sessionToken,
                                voter_id: this.voter.id,
                                kandidat_id: this.selectedCandidate.id
                            })
                        });
                        const data = await res.json();
                        this.submitting = false;
                        if (res.ok && data.status === 'success') {
                            this.confirmModal = false;
                            this.step = 'success';
                        } else {
                            this.submitError = data.message || 'Gagal mengirim suara.';
                        }
                    } catch (e) {
                        this.submitting = false;
                        this.submitError = 'Gagal terhubung ke server saat mengirim suara.';
                    }
                }
            };
        }
    </script>
</body>

</html>
