<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Pemilih Berbarcode - Pilketos {{ $periode?->tahun_ajaran }}</title>
    @php
        $printFormat = request('format', 'a4') === 'thermal58' ? 'thermal58' : 'a4';
        $isThermal = $printFormat === 'thermal58';
        $barcodeOrient = request('orient', 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';
    @endphp
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @if($isThermal)
            @page {
                size: 58mm auto;
                margin: 0mm;
            }
            .thermal-roll {
                width: 54mm;
                max-width: 100%;
                margin: 0 auto;
                background: #ffffff;
                color: #000000;
            }
            .thermal-slip {
                width: 100%;
                padding: 3mm 1.5mm 2.5mm;
                color: #000000;
                break-inside: avoid;
                page-break-inside: avoid;
            }
            .thermal-barcode {
                background: #ffffff !important;
                padding: 2mm 2mm;
            }
            .thermal-barcode img.barcode-horizontal {
                width: 44mm !important;
                max-width: 100%;
                height: 12mm !important;
                margin: 0 auto;
                display: block;
                image-rendering: pixelated;
                image-rendering: crisp-edges;
            }
            .thermal-barcode-vertical-wrap {
                height: 62mm;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                background: #ffffff !important;
            }
            .thermal-barcode-vertical-inner {
                transform: rotate(90deg);
                transform-origin: center center;
                width: 58mm;
                text-align: center;
                flex-shrink: 0;
            }
            .thermal-barcode-vertical-inner img {
                width: 54mm !important;
                height: 16mm !important;
                margin: 0 auto;
                display: block;
                image-rendering: pixelated;
                image-rendering: crisp-edges;
            }
        @endif
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            @if($isThermal)
                .thermal-roll {
                    width: 48mm !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    border: none !important;
                }
                .thermal-slip {
                    padding: 2mm 1mm !important;
                }
            @endif
            .page-break {
                page-break-after: always;
            }
            .card-item {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900 font-sans p-6">

    <!-- Top Toolbar (Hidden on Print) -->
    <div class="no-print max-w-5xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-gray-200 space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="font-bold text-lg text-gray-800">Cetak Kartu Pemilih Berbarcode 1D</h1>
                <p class="text-xs text-gray-500">
                    Total tampil: <strong>{{ $voters->count() }}</strong> Pemilih &bull;
                    Mode aktif: <strong class="text-gray-800">{{ $isThermal ? 'Struk Thermal 58mm (C58BT)' : 'Kartu A4 (2 Kolom)' }}</strong>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <!-- Pilihan Mode Cetak -->
                <div class="inline-flex rounded-xl bg-gray-100 p-1 border border-gray-200">
                    <a href="{{ request()->fullUrlWithQuery(['format' => 'a4']) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ !$isThermal ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                        Opsi 1: Kartu A4
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['format' => 'thermal58']) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $isThermal ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-500 hover:text-gray-800' }}">
                        Opsi 2: Struk Thermal 58mm
                    </a>
                </div>

                <button onclick="window.print()" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-md flex items-center gap-2 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $isThermal ? 'Cetak Struk 58mm (Ctrl + P)' : 'Cetak Semua Kartu (Ctrl + P)' }}</span>
                </button>
                <button onclick="window.close()" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold">
                    Tutup
                </button>
            </div>
        </div>

        <!-- Filter Cetak Per Kelas & Jumlah -->
        <form method="GET" action="{{ route('osis.pilketos.dpt.print') }}" class="pt-3 border-t border-gray-100 grid grid-cols-1 sm:grid-cols-5 gap-2.5 items-end">
            <input type="hidden" name="format" value="{{ $printFormat }}">
            @if(request()->filled('ids'))
                <input type="hidden" name="ids" value="{{ request('ids') }}">
            @endif
            <div>
                <label class="block text-[11px] font-bold text-gray-500 mb-1">Cetak Per Kelas / Unit</label>
                <select name="kelas" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border-gray-200 text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="">-- Semua Kelas / Unit --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-500 mb-1">Status Memilih</label>
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border-gray-200 text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="">Semua Status</option>
                    <option value="belum_memilih" {{ request('status') === 'belum_memilih' ? 'selected' : '' }}>Belum Memilih</option>
                    <option value="sudah_memilih" {{ request('status') === 'sudah_memilih' ? 'selected' : '' }}>Sudah Memilih</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-500 mb-1">Batasi Jumlah (Uji Cetak / Batch)</label>
                <select name="limit" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border-gray-200 text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                    <option value="">Semua Pemilih ({{ $voters->count() }})</option>
                    <option value="1" {{ request('limit') == '1' ? 'selected' : '' }}>Uji Cetak 1 Slip Saja</option>
                    <option value="5" {{ request('limit') == '5' ? 'selected' : '' }}>5 Slip Teratas</option>
                    <option value="10" {{ request('limit') == '10' ? 'selected' : '' }}>10 Slip Teratas</option>
                    <option value="20" {{ request('limit') == '20' ? 'selected' : '' }}>20 Slip Teratas</option>
                </select>
            </div>
            @if($isThermal)
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 mb-1">Posisi Barcode (C58BT)</label>
                    <select name="orient" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border-gray-200 text-xs focus:border-rose-500 focus:ring focus:ring-rose-200">
                        <option value="horizontal" {{ $barcodeOrient === 'horizontal' ? 'selected' : '' }}>Horizontal (44mm x 12mm)</option>
                        <option value="vertical" {{ $barcodeOrient === 'vertical' ? 'selected' : '' }}>Vertikal 90° (Rekomendasi C58BT - Lancar)</option>
                    </select>
                </div>
            @endif
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 bg-gray-800 hover:bg-gray-900 text-white rounded-xl text-xs font-bold transition-colors">
                    Terapkan
                </button>
                @if(request()->hasAny(['kelas', 'status', 'limit', 'search', 'ids']))
                    <a href="{{ route('osis.pilketos.dpt.print', ['format' => $printFormat]) }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl text-xs font-semibold">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="no-print max-w-5xl mx-auto mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold text-center">
            {{ session('success') }}
        </div>
    @endif

    @if($isThermal)
        @php
            $hasLongTokens = $voters->contains(fn ($v) => !preg_match('/^\d{10}$/', (string) $v->barcode_token));
        @endphp
        <div class="no-print max-w-2xl mx-auto mb-4 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <strong>Tips C58BT:</strong> Pilih printer 58mm, <strong>Margins: None</strong>, matikan <strong>Headers &amp; Footers</strong>.
                @if($hasLongTokens)
                    <span class="block text-rose-700 font-semibold mt-0.5">Terdeteksi token lama (huruf/panjang) yang terlalu rapat di kertas 58mm. Klik tombol di kanan agar barcode lebih tebal &amp; mudah discan!</span>
                @endif
            </div>
            @if($hasLongTokens)
                <form action="{{ route('osis.pilketos.dpt.optimize-tokens') }}" method="POST" onsubmit="return confirm('Ubah semua token pemilih yang belum memilih ke format 10-digit angka (Code 128C) agar lebih tebal dan mudah discan di printer 58mm?')" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition-colors">
                        Optimalkan Barcode (10 Digit)
                    </button>
                </form>
            @endif
        </div>

        <!-- Thermal 58mm Receipt Layout -->
        <div class="thermal-roll shadow-md border border-gray-200 rounded-lg overflow-hidden">
            @forelse($voters as $v)
                <div class="thermal-slip">
                    <div class="text-center border-b border-black pb-1.5 mb-1.5">
                        <div class="text-[10px] font-black uppercase tracking-tight leading-tight">SMK TELKOM LAMPUNG</div>
                        <div class="text-[8.5px] font-bold uppercase tracking-wider">KPU PILKETOS {{ $periode?->tahun_ajaran ?? '2026/2027' }}</div>
                    </div>

                    <div class="mb-1.5">
                        <div class="text-[8px] uppercase font-bold tracking-wider">Pemilih:</div>
                        <div class="text-[11px] font-black leading-tight uppercase break-words">{{ $v->nama_pemilih }}</div>
                        <div class="text-[9px] font-mono leading-snug mt-0.5">
                            <div>{{ ($v->tipe_pemilih ?? 'siswa') === 'siswa' ? 'NIS' : 'NIP/ID' }}: <strong>{{ $v->nis }}</strong></div>
                            <div>{{ ($v->tipe_pemilih ?? 'siswa') === 'siswa' ? 'Kelas' : 'Unit' }}: <strong>{{ $v->kelas }}</strong></div>
                        </div>
                    </div>

                    <div class="py-1 text-center">
                        @if($barcodeOrient === 'vertical')
                            <div class="thermal-barcode-vertical-wrap">
                                <div class="thermal-barcode-vertical-inner">
                                    @if($v->thermal_barcode_png)
                                        <img src="data:image/png;base64,{{ $v->thermal_barcode_png }}" alt="{{ $v->barcode_token }}">
                                    @else
                                        {!! $v->barcode_svg !!}
                                    @endif
                                    <div class="font-mono text-[10px] font-black tracking-widest mt-1">
                                        {{ $v->barcode_token }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="thermal-barcode">
                                @if($v->thermal_barcode_png)
                                    <img class="barcode-horizontal" src="data:image/png;base64,{{ $v->thermal_barcode_png }}" alt="{{ $v->barcode_token }}">
                                @else
                                    {!! $v->barcode_svg !!}
                                @endif
                            </div>
                            <div class="font-mono text-[9.5px] font-black tracking-widest mt-1">
                                {{ $v->barcode_token }}
                            </div>
                        @endif
                    </div>

                    <div class="text-center text-[8px] leading-tight mt-1 pt-1 border-t border-dotted border-black">
                        <div>Tunjukkan ke panitia bilik suara</div>
                        <div class="font-bold">*Berlaku 1x pilih &bull; DPT Resmi*</div>
                    </div>

                    <!-- Manual Tear-off Guide (Auto-cutter: NO) -->
                    <div class="mt-2.5 pt-1 text-center text-[8px] font-mono tracking-widest border-b border-dashed border-black pb-1.5">
                        &mdash; Potong di sini &mdash;
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-gray-500">
                    Belum ada data pemilih yang sesuai kriteria filter.
                </div>
            @endforelse
        </div>
    @else
        <!-- Cards Grid (A4 2 Kolom) -->
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($voters as $v)
            <div class="card-item bg-white border-2 border-dashed border-gray-300 rounded-2xl p-5 flex flex-col justify-between shadow-sm relative overflow-hidden">
                <!-- Watermark / Accent -->
                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-rose-50 rounded-full opacity-50 pointer-events-none"></div>

                <div>
                    <!-- Header Kartu -->
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-rose-600 to-rose-700 text-white font-black text-xs flex items-center justify-center shadow-sm">
                                OSIS
                            </div>
                            <div>
                                <div class="text-[11px] font-black tracking-tight text-gray-900 uppercase">SMK TELKOM LAMPUNG</div>
                                <div class="text-[9px] text-rose-600 font-bold tracking-wider uppercase">KPU PEMILIHAN KETUA OSIS</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-0.5 rounded bg-gray-100 text-[9px] font-mono font-bold text-gray-600 uppercase">
                                {{ $periode?->tahun_ajaran ?? '2026/2027' }}
                            </span>
                        </div>
                    </div>

                    <!-- Identitas Pemilih -->
                    <div class="space-y-1 mb-4">
                        <div class="text-[10px] text-gray-400 uppercase tracking-wider font-semibold">Nama Pemilih:</div>
                        <div class="text-sm font-black text-gray-800 leading-tight line-clamp-1">{{ $v->nama_pemilih }}</div>
                        <div class="flex items-center gap-3 text-[11px] font-mono text-gray-600 mt-1">
                            <div>{{ ($v->tipe_pemilih ?? 'siswa') === 'siswa' ? 'NIS' : 'NIP/ID' }}: <strong class="text-gray-800">{{ $v->nis }}</strong></div>
                            <div>&bull;</div>
                            <div>{{ ($v->tipe_pemilih ?? 'siswa') === 'siswa' ? 'Kelas' : 'Unit' }}: <strong class="text-rose-600">{{ $v->kelas }}</strong></div>
                        </div>
                    </div>
                </div>

                <!-- 1D Barcode Container -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 text-center space-y-1">
                    <div class="flex justify-center items-center overflow-hidden py-1">
                        <div class="w-full max-w-[280px]">
                            {!! $v->barcode_svg !!}
                        </div>
                    </div>
                    <div class="font-mono text-xs font-black tracking-widest text-gray-800">
                        {{ $v->barcode_token }}
                    </div>
                    <div class="text-[8px] text-gray-400 uppercase tracking-wider">
                        Tunjukkan barcode ini ke panitia penjaga bilik suara
                    </div>
                </div>

                <!-- Footer Peraturan -->
                <div class="mt-3 pt-2 border-t border-gray-100 flex items-center justify-between text-[9px] text-gray-400">
                    <span class="italic">*Hanya berlaku 1x pemilihan (Anti Kecurangan)</span>
                    <span class="font-mono uppercase font-bold text-gray-500">DPT RESMI</span>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12 bg-white rounded-3xl border border-gray-200 text-gray-400">
                Belum ada data pemilih yang sesuai kriteria filter.
            </div>
        @endforelse
    </div>
    @endif

</body>
</html>
