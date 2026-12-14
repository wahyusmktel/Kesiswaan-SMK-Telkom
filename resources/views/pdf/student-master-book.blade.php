<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Induk Peserta Didik - {{ $student->nama_lengkap }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 18mm 18mm;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            color: #0f172a;
            font-family: Helvetica, Arial, DejaVu Sans, sans-serif;
            font-size: 8.8pt;
            line-height: 1.42;
        }
        h1, h2, h3, h4, p { margin: 0; }

        /* COVER PAGE (DomPDF uses content-box: never combine width:100% with padding/border on divs) */
        .cover-outer {
            width: auto;
            border: 2.2pt solid #1e293b;
            padding: 2mm;
            background-color: #ffffff;
        }
        .cover-inner {
            width: auto;
            height: 233mm;
            border: 0.9pt solid #991b1b;
            padding: 12mm 10mm 9mm 10mm;
            text-align: center;
            position: relative;
        }
        .cover-ministry {
            font-size: 8.2pt;
            font-weight: bold;
            letter-spacing: 1.3px;
            color: #475569;
            text-transform: uppercase;
        }
        .cover-logo-wrap {
            margin: 7mm auto 5mm auto;
            height: 26mm;
        }
        .cover-logo-wrap img {
            max-height: 26mm;
            max-width: 62mm;
        }
        .cover-logo-fallback {
            width: 24mm;
            height: 24mm;
            margin: 0 auto;
            border: 2pt solid #991b1b;
            color: #991b1b;
            font-size: 18pt;
            font-weight: bold;
            line-height: 22mm;
        }
        .cover-divider {
            width: 56mm;
            height: 2pt;
            background-color: #991b1b;
            margin: 3mm auto 4.5mm auto;
        }
        .cover-title {
            font-size: 19pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.8px;
        }
        .cover-subtitle {
            font-size: 11pt;
            font-weight: bold;
            color: #991b1b;
            letter-spacing: 1.3px;
            margin-top: 1.8mm;
        }
        .cover-docno {
            margin-top: 2mm;
            font-size: 8.5pt;
            color: #475569;
        }
        .cover-card {
            width: auto;
            margin: 8mm 3mm 0 3mm;
            border: 1pt solid #334155;
            background-color: #f8fafc;
            padding: 5mm 5.5mm;
            text-align: left;
        }
        .cover-card-header {
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #64748b;
            border-bottom: 0.8pt solid #cbd5e1;
            padding-bottom: 2mm;
            margin-bottom: 4mm;
            text-align: center;
        }
        .cover-id-layout {
            width: 100%;
            border-collapse: collapse;
        }
        .cover-id-layout td {
            border: 0;
            padding: 0;
            vertical-align: top;
        }
        .photo-frame {
            width: 28mm;
            height: 37mm;
            border: 0.8pt solid #64748b;
            background-color: #ffffff;
            text-align: center;
        }
        .photo-frame img {
            width: 28mm;
            height: 37mm;
        }
        .photo-placeholder {
            padding-top: 13mm;
            font-size: 7.5pt;
            font-weight: bold;
            color: #94a3b8;
            line-height: 1.4;
        }
        .cover-meta-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cover-meta-table td {
            border: 0;
            padding: 1.6mm 1.5mm;
            font-size: 9.2pt;
            vertical-align: top;
        }
        .cover-meta-label {
            width: 41%;
            color: #475569;
            font-weight: bold;
            white-space: nowrap;
        }
        .cover-meta-sep {
            width: 3%;
            color: #64748b;
        }
        .cover-meta-val {
            width: 56%;
            color: #0f172a;
            font-weight: bold;
        }
        .cover-footer {
            position: absolute;
            bottom: 9mm;
            left: 10mm;
            right: 10mm;
            text-align: center;
            border-top: 0.8pt solid #cbd5e1;
            padding-top: 4mm;
        }
        .cover-school-name {
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.6px;
        }
        .cover-school-meta {
            font-size: 8pt;
            color: #475569;
            margin-top: 1.2mm;
            line-height: 1.45;
        }

        /* INNER PAGES */
        .page-break { page-break-before: always; }
        .running-header {
            border-bottom: 1.6pt solid #991b1b;
            padding-bottom: 2.5mm;
            margin-bottom: 4.5mm;
        }
        .running-header table { width: 100%; border-collapse: collapse; }
        .running-header td { border: 0; padding: 0; vertical-align: bottom; }
        .rh-title { font-size: 9.5pt; font-weight: bold; color: #0f172a; letter-spacing: 0.3px; }
        .rh-student { font-size: 9.2pt; font-weight: bold; color: #991b1b; }
        .rh-sub { font-size: 7.4pt; color: #64748b; margin-top: 0.6mm; }

        .section {
            margin-bottom: 4.5mm;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #1e293b;
            color: #ffffff;
            padding: 1.8mm 3mm;
            font-size: 8.8pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            border-left: 3.5pt solid #b91c1c;
            margin-bottom: 2mm;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th,
        table.data-table td {
            border: 0.6pt solid #cbd5e1;
            padding: 1.5mm 2.2mm;
            vertical-align: top;
            font-size: 8.4pt;
        }
        table.data-table th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: left;
            border-bottom: 0.9pt solid #94a3b8;
        }
        table.data-table tr:nth-child(even) td.zebra {
            background-color: #f8fafc;
        }
        td.col-no {
            width: 24px;
            text-align: center;
            color: #475569;
            background-color: #f8fafc;
            font-weight: bold;
        }
        td.col-label {
            width: 33%;
            background-color: #f8fafc;
            color: #334155;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .muted { color: #64748b; }

        .summary-row td {
            background-color: #f1f5f9 !important;
            font-weight: bold;
            border-top: 0.9pt solid #64748b !important;
        }

        /* Leger Nilai e-Rapor Section */
        .leger-box {
            border: 0.8pt solid #94a3b8;
            margin-bottom: 4.5mm;
            page-break-inside: avoid;
        }
        .leger-box-header {
            background-color: #0f172a;
            color: #ffffff;
            padding: 1.6mm 2.6mm;
            font-size: 7.8pt;
            font-weight: bold;
        }
        .leger-box-header table {
            width: 100%;
            border-collapse: collapse;
        }
        .leger-box-header td {
            border: 0;
            padding: 0;
            color: #ffffff;
        }
        table.leger-matrix {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }
        table.leger-matrix th,
        table.leger-matrix td {
            border: 0.5pt solid #cbd5e1;
            padding: 1.1mm 0.4mm;
            text-align: center;
            font-size: 6.4pt;
            overflow: hidden;
        }
        table.leger-matrix th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
        }
        table.leger-matrix th.stat-head {
            background-color: #e2e8f0;
        }
        table.leger-matrix th.abs-head {
            background-color: #ffe4e6;
            color: #881337;
        }
        table.leger-detail {
            width: 100%;
            border-collapse: collapse;
        }
        table.leger-detail td {
            border: 0.5pt solid #e2e8f0;
            padding: 1mm 1.8mm;
            font-size: 7.4pt;
            vertical-align: middle;
        }
        .leger-code-badge {
            font-weight: bold;
            color: #991b1b;
        }
        .leger-meta-footer {
            background-color: #f8fafc;
            border-top: 0.6pt solid #cbd5e1;
            padding: 1.4mm 2.4mm;
            font-size: 7.4pt;
            color: #334155;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6mm;
            page-break-inside: avoid;
        }
        .sign-table td {
            width: 50%;
            border: 0;
            text-align: center;
            vertical-align: top;
            padding: 0 6mm;
            font-size: 8.8pt;
        }
        .sign-space {
            height: 20mm;
        }
        .end-banner {
            margin-top: 7mm;
            padding: 2.2mm;
            border-top: 0.8pt double #94a3b8;
            border-bottom: 0.8pt double #94a3b8;
            text-align: center;
            font-size: 7.8pt;
            font-weight: bold;
            letter-spacing: 1.2px;
            color: #475569;
        }

        .attachment-page {
            page-break-before: always;
            text-align: center;
        }
        .attachment-page img {
            max-width: 100%;
            max-height: 220mm;
            border: 0.6pt solid #cbd5e1;
            padding: 2mm;
        }
    </style>
</head>
<body>
    @php
        $dapodik = $student->dapodik;
        $additional = $book?->additional_data ?? [];
        $formatDate = function ($date) {
            if (! $date) return '-';
            try {
                $c = $date instanceof \Carbon\CarbonInterface ? $date->copy() : \Carbon\Carbon::parse($date);
                return $c->locale('id')->translatedFormat('d F Y');
            } catch (\Throwable $e) {
                return '-';
            }
        };

        $kelasNama = $rombel?->kelas?->nama_kelas ?? $dapodik?->rombel_saat_ini ?? '-';
        $upperKelas = strtoupper((string) $kelasNama);
        $inferredProg = match (true) {
            str_contains($upperKelas, 'TJA') || str_contains($upperKelas, 'TEL') => 'Teknik Jaringan Akses Telekomunikasi',
            str_contains($upperKelas, 'TKJ') || str_contains($upperKelas, 'TJKT') => 'Teknik Komputer dan Jaringan',
            str_contains($upperKelas, 'RPL') || str_contains($upperKelas, 'PPLG') => 'Rekayasa Perangkat Lunak',
            str_contains($upperKelas, 'ANI') => 'Animasi',
            str_contains($upperKelas, 'DKV') || str_contains($upperKelas, 'MM') => 'Desain Komunikasi Visual',
            default => null,
        };
        $programKeahlian = data_get($additional, 'accepted_program') ?: ($inferredProg ?: '-');
        $bidangKeahlian = data_get($additional, 'bidang_keahlian') ?: 'Teknologi Informasi';
        $noDokumen = data_get($additional, 'no_induk_dokumen') ?: ('BI-' . $student->nis);

        // Bangun alamat lengkap standar Indonesia (hindari duplikasi prefix Kec. / Desa)
        $cleanKec = $dapodik?->kecamatan ? preg_replace('/^(kec\.?|kecamatan)\s+/i', '', trim($dapodik->kecamatan)) : null;
        $cleanKel = $dapodik?->kelurahan ? preg_replace('/^(desa|kel\.?|kelurahan)\s+/i', '', trim($dapodik->kelurahan)) : null;
        $cleanDusun = $dapodik?->dusun ? preg_replace('/^(dusun)\s+/i', '', trim($dapodik->dusun)) : null;
        $alamatParts = array_filter([
            $dapodik?->alamat ?: $student->alamat,
            ($dapodik?->rt || $dapodik?->rw) ? ('RT ' . ($dapodik?->rt ?: '-') . ' / RW ' . ($dapodik?->rw ?: '-')) : null,
            $cleanDusun ? ('Dusun ' . $cleanDusun) : null,
            $cleanKel ? ('Desa/Kel. ' . $cleanKel) : null,
            $cleanKec ? ('Kec. ' . $cleanKec) : null,
            $dapodik?->kode_pos ? ('Kode Pos ' . $dapodik->kode_pos) : null,
        ]);
        $alamatLengkap = ! empty($alamatParts) ? implode(', ', $alamatParts) : '-';

        $predicateFor = function ($score) {
            if (! is_numeric($score)) return '-';
            $s = (float) $score;
            return match (true) {
                $s >= 90 => 'A (Sangat Baik)',
                $s >= 80 => 'B (Baik)',
                $s >= 70 => 'C (Cukup)',
                default  => 'D (Perlu Bimbingan)',
            };
        };

        $statusLabelMap = [
            'aktif' => 'Aktif Mengikuti Pembelajaran',
            'lulus' => 'Tamat Belajar / Lulus',
            'pindah' => 'Mutasi / Pindah Sekolah',
            'keluar' => 'Mengundurkan Diri / Keluar',
        ];
        $statusCode = $book?->student_status ?: ($student->status === 'alumni' ? 'lulus' : 'aktif');
        $statusResmi = $statusLabelMap[$statusCode] ?? ucfirst($statusCode);

        $penempatan = $student->penempatan;
        $pklCompany = data_get($additional, 'pkl_company') ?: $penempatan?->industri?->nama_industri;
        $pklAddress = data_get($additional, 'pkl_address') ?: $penempatan?->industri?->alamat;
        $pklPeriod = data_get($additional, 'pkl_period')
            ?: ($penempatan?->tanggal_mulai ? ($penempatan->tanggal_mulai_formatted . ' s.d. ' . $penempatan->tanggal_selesai_formatted) : null);
        $pklMentorIndustri = $penempatan?->nama_pembimbing_industri;
        $pklMentorSekolah = $penempatan?->guruPembimbing?->nama_lengkap;
        $pklScore = data_get($additional, 'pkl_score');
        $pklCert = data_get($additional, 'pkl_certificate_number');

        $scholarships = collect(data_get($additional, 'scholarships', []))
            ->filter(fn ($r) => filled($r['year'] ?? null) || filled($r['source'] ?? null))
            ->values();
    @endphp

    {{-- ================================================================= --}}
    {{-- HALAMAN 1: SAMPUL / COVER RESMI BUKU INDUK PESERTA DIDIK          --}}
    {{-- ================================================================= --}}
    <div class="cover-outer">
        <div class="cover-inner">
            <div class="cover-ministry">Dokumen Arsip Sekolah &bull; Satuan Pendidikan Menengah Kejuruan</div>

            <div class="cover-logo-wrap">
                @if($schoolLogoDataUri)
                    <img src="{{ $schoolLogoDataUri }}" alt="Logo Sekolah">
                @else
                    <div class="cover-logo-fallback">SMK</div>
                @endif
            </div>

            <div class="cover-title">BUKU INDUK PESERTA DIDIK</div>
            <div class="cover-subtitle">SEKOLAH MENENGAH KEJURUAN (SMK)</div>
            <div class="cover-divider"></div>
            <div class="cover-docno">Nomor Arsip Buku Induk: <strong>{{ $noDokumen }}</strong></div>

            <div class="cover-card">
                <div class="cover-card-header">Identitas Pokok Peserta Didik</div>
                <table class="cover-id-layout">
                    <tr>
                        <td style="width: 33mm;">
                            <div class="photo-frame">
                                @if($studentPhotoDataUri)
                                    <img src="{{ $studentPhotoDataUri }}" alt="Pas Foto">
                                @else
                                    <div class="photo-placeholder">PAS FOTO<br>RESMI<br>3 &times; 4 cm</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <table class="cover-meta-table">
                                <tr>
                                    <td class="cover-meta-label">Nama Peserta Didik</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val" style="font-size: 10.5pt;">{{ mb_strtoupper($student->nama_lengkap) }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">Nomor Induk Siswa (NIS)</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $student->nis }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">NISN</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $dapodik?->nisn ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">Bidang Keahlian</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $bidangKeahlian }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">Program / Konsentrasi</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $programKeahlian }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">Kelas / Rombel</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $kelasNama }}</td>
                                </tr>
                                <tr>
                                    <td class="cover-meta-label">Status Peserta Didik</td>
                                    <td class="cover-meta-sep">:</td>
                                    <td class="cover-meta-val">{{ $statusResmi }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="cover-footer">
                <div class="cover-school-name">{{ mb_strtoupper($schoolName) }}</div>
                <div class="cover-school-meta">
                    NPSN: <strong>{{ $npsn ?: '-' }}</strong><br>
                    {{ $schoolAddress }}
                    @if($schoolPhone || $schoolEmail)
                        <br>
                        {{ $schoolPhone ? 'Telp. ' . $schoolPhone : '' }}
                        {{ ($schoolPhone && $schoolEmail) ? ' • ' : '' }}
                        {{ $schoolEmail ? 'Email: ' . $schoolEmail : '' }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- HALAMAN 2: LEMBAR I - IDENTITAS DIRI & TEMPAT TINGGAL             --}}
    {{-- ================================================================= --}}
    <div class="page-break">
        @include('pdf.partials.student-master-book-header')

        <div class="section">
            <div class="section-title">A. KETERANGAN TENTANG DIRI PESERTA DIDIK</div>
            <table class="data-table">
                @php
                    $jkRaw = $student->jenis_kelamin ?: $dapodik?->jenis_kelamin;
                    $jkFormatted = ($jkRaw === 'L' || strtolower((string) $jkRaw) === 'laki-laki')
                        ? 'Laki-laki (L)'
                        : (($jkRaw === 'P' || strtolower((string) $jkRaw) === 'perempuan') ? 'Perempuan (P)' : '-');

                    $ttlFormatted = ($student->tempat_lahir ?: $dapodik?->tempat_lahir ?: '-')
                        . ', ' . $formatDate($student->tanggal_lahir ?: $dapodik?->tanggal_lahir);

                    $identityRows = [
                        ['1', 'Nama Lengkap Peserta Didik', $student->nama_lengkap],
                        ['2', 'Nomor Induk Siswa (NIS / NIPD)', $student->nis . ($dapodik?->nipd && $dapodik->nipd !== $student->nis ? ' / ' . $dapodik->nipd : '')],
                        ['3', 'Nomor Induk Siswa Nasional (NISN)', $dapodik?->nisn],
                        ['4', 'Nomor Induk Kependudukan (NIK)', $dapodik?->nik],
                        ['5', 'Nomor Kartu Keluarga (No. KK)', $dapodik?->no_kk],
                        ['6', 'No. Registrasi Akta Kelahiran', $dapodik?->no_registrasi_akta_lahir],
                        ['7', 'Tempat, Tanggal Lahir', $ttlFormatted],
                        ['8', 'Jenis Kelamin', $jkFormatted],
                        ['9', 'Agama & Kepercayaan', $dapodik?->agama],
                        ['10', 'Kewarganegaraan', data_get($additional, 'citizenship') ?: 'Indonesia (WNI)'],
                        ['11', 'Anak ke- / Jumlah Saudara Kandung', ($dapodik?->anak_ke_berapa ?? '-') . ' dari ' . (($dapodik?->jumlah_saudara_kandung !== null) ? ($dapodik->jumlah_saudara_kandung + 1) . ' bersaudara (' . $dapodik->jumlah_saudara_kandung . ' saudara kandung)' : '-')],
                        ['12', 'Status dalam Keluarga', data_get($additional, 'child_status') ?: 'Anak Kandung'],
                        ['13', 'Bahasa Sehari-hari di Rumah', data_get($additional, 'daily_language') ?: 'Bahasa Indonesia'],
                        ['14', 'Kegemaran / Hobi & Cita-cita', trim((data_get($additional, 'hobby') ?: '-') . ' / ' . (data_get($additional, 'aspiration') ?: '-'))],
                    ];
                @endphp
                @foreach($identityRows as [$no, $label, $val])
                    <tr>
                        <td class="col-no">{{ $no }}.</td>
                        <td class="col-label">{{ $label }}</td>
                        <td class="zebra">{{ filled($val) ? $val : '-' }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">B. KETERANGAN TEMPAT TINGGAL &amp; KONTAK</div>
            <table class="data-table">
                @foreach([
                    ['15', 'Alamat Lengkap Tempat Tinggal', $alamatLengkap],
                    ['16', 'Status / Jenis Tempat Tinggal', $dapodik?->jenis_tinggal],
                    ['17', 'Alat Transportasi & Jarak ke Sekolah', ($dapodik?->alat_transportasi ?: '-') . ($dapodik?->jarak_rumah_ke_sekolah ? ' (' . $dapodik->jarak_rumah_ke_sekolah . ' km)' : '')],
                    ['18', 'Nomor Telepon / HP Peserta Didik', $dapodik?->hp ?: $dapodik?->telepon],
                    ['19', 'Alamat Surat Elektronik (Email)', $dapodik?->email],
                ] as [$no, $label, $val])
                    <tr>
                        <td class="col-no">{{ $no }}.</td>
                        <td class="col-label">{{ $label }}</td>
                        <td class="zebra">{{ filled($val) ? $val : '-' }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- HALAMAN 3: LEMBAR II - KELUARGA, PENERIMAAN, KESEHATAN, BEASISWA  --}}
    {{-- ================================================================= --}}
    <div class="page-break">
        @include('pdf.partials.student-master-book-header')

        <div class="section avoid-break">
            <div class="section-title">C. KETERANGAN TENTANG ORANG TUA KANDUNG DAN WALI</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 24px; text-align: center;">No.</th>
                        <th style="width: 25%;">Unsur Data Keluarga</th>
                        <th style="width: 24%;">Ayah Kandung</th>
                        <th style="width: 24%;">Ibu Kandung</th>
                        <th style="width: 23%;">Wali Peserta Didik</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['20', 'Nama Lengkap', [$dapodik?->nama_ayah, $dapodik?->nama_ibu, $dapodik?->nama_wali]],
                        ['21', 'NIK', [$dapodik?->nik_ayah, $dapodik?->nik_ibu, $dapodik?->nik_wali]],
                        ['22', 'Tahun Lahir', [$dapodik?->tahun_lahir_ayah, $dapodik?->tahun_lahir_ibu, $dapodik?->tahun_lahir_wali]],
                        ['23', 'Pendidikan Terakhir', [$dapodik?->jenjang_pendidikan_ayah, $dapodik?->jenjang_pendidikan_ibu, $dapodik?->jenjang_pendidikan_wali]],
                        ['24', 'Pekerjaan Utama', [$dapodik?->pekerjaan_ayah, $dapodik?->pekerjaan_ibu, $dapodik?->pekerjaan_wali]],
                        ['25', 'Penghasilan Bulanan', [$dapodik?->penghasilan_ayah, $dapodik?->penghasilan_ibu, $dapodik?->penghasilan_wali]],
                    ] as [$no, $label, $vals])
                        <tr>
                            <td class="col-no">{{ $no }}.</td>
                            <td class="col-label">{{ $label }}</td>
                            @foreach($vals as $v)
                                <td class="zebra">{{ filled($v) ? $v : '-' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td class="col-no">26.</td>
                        <td class="col-label">Alamat &amp; No. Telepon Orang Tua/Wali</td>
                        <td colspan="3" class="zebra">
                            {{ data_get($additional, 'parent_address') ?: ($dapodik?->alamat ?: $student->alamat ?: '-') }}
                            &bull; Telp/HP: <strong>{{ data_get($additional, 'guardian_phone') ?: ($dapodik?->telepon ?: '-') }}</strong>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">D. KETERANGAN PENDIDIKAN SEBELUMNYA &amp; PENERIMAAN DI SEKOLAH INI</div>
            <table class="data-table">
                @foreach([
                    ['27', 'Asal Sekolah Sebelumnya (SMP/MTs/Sederajat)', $book?->previous_school ?: $dapodik?->sekolah_asal],
                    ['28', 'Nomor & Tanggal Ijazah Sebelumnya', ($book?->previous_diploma_number ?: $dapodik?->no_seri_ijazah ?: '-') . ' / ' . $formatDate($book?->previous_diploma_date)],
                    ['29', 'Nomor SKHUN / No. Peserta Ujian Nasional', ($dapodik?->skhun ?: '-') . ($dapodik?->no_peserta_ujian_nasional ? ' / ' . $dapodik->no_peserta_ujian_nasional : '')],
                    ['30', 'Tanggal Diterima & Status Penerimaan', $formatDate($book?->admission_date) . ' (' . ($book?->admission_status ?: 'Peserta Didik Baru') . ')'],
                    ['31', 'Diterima di Tingkat / Program Keahlian', (data_get($additional, 'accepted_grade') ?: 'X') . ' — ' . ($programKeahlian !== '-' ? $programKeahlian : $kelasNama)],
                ] as [$no, $label, $val])
                    <tr>
                        <td class="col-no">{{ $no }}.</td>
                        <td class="col-label">{{ $label }}</td>
                        <td class="zebra">{{ filled($val) ? $val : '-' }}</td>
                    </tr>
                @endforeach
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">E. KETERANGAN KESEHATAN &amp; JASMANI</div>
            <table class="data-table">
                <tr>
                    <td class="col-no">32.</td>
                    <td class="col-label" style="width: 24%;">Golongan Darah</td>
                    <td style="width: 22%;">{{ $book?->blood_type ?: '-' }}</td>
                    <td class="col-label" style="width: 24%;">Tinggi / Berat / Lingkar Kepala</td>
                    <td>{{ $dapodik?->tinggi_badan ?: '-' }} cm / {{ $dapodik?->berat_badan ?: '-' }} kg / {{ $dapodik?->lingkar_kepala ?: '-' }} cm</td>
                </tr>
                <tr>
                    <td class="col-no">33.</td>
                    <td class="col-label">Kebutuhan Khusus</td>
                    <td colspan="3">{{ $book?->special_needs_notes ?: $dapodik?->kebutuhan_khusus ?: 'Tidak Ada' }}</td>
                </tr>
                <tr>
                    <td class="col-no">34.</td>
                    <td class="col-label">Riwayat Penyakit / Kelainan Jasmani</td>
                    <td colspan="3">{{ $book?->medical_history ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="col-no">35.</td>
                    <td class="col-label">Catatan Pemeriksaan Kesehatan</td>
                    <td colspan="3">{{ data_get($additional, 'health_notes') ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">F. KETERANGAN BEASISWA &amp; PROGRAM BANTUAN PENDIDIKAN</div>
            <table class="data-table">
                <tr>
                    <td class="col-label" style="width: 28%;">Kartu Indonesia Pintar (KIP)</td>
                    <td style="width: 22%;">{{ $dapodik?->penerima_kip ? ($dapodik->penerima_kip . ($dapodik->nomor_kip ? ' (' . $dapodik->nomor_kip . ')' : '')) : '-' }}</td>
                    <td class="col-label" style="width: 25%;">KPS / PKH &amp; Layak PIP</td>
                    <td>KPS: {{ $dapodik?->penerima_kps ?: '-' }} &bull; PIP: {{ $dapodik?->layak_pip ?: '-' }}</td>
                </tr>
            </table>
            @if($scholarships->isNotEmpty())
                <table class="data-table" style="margin-top: 1.5mm;">
                    <thead>
                        <tr>
                            <th style="width: 28px; text-align: center;">No.</th>
                            <th style="width: 110px;">Tahun / Kelas</th>
                            <th>Jenis / Sumber Beasiswa</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($scholarships as $sc)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $sc['year'] ?? '-' }}</td>
                                <td>{{ $sc['source'] ?? '-' }}</td>
                                <td>{{ $sc['notes'] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- HALAMAN 4+: LEMBAR III - CATATAN PERKEMBANGAN AKADEMIK SEMESTER   --}}
    {{-- ================================================================= --}}
    @forelse($book?->periods ?? [] as $period)
        @php
            $grades = collect($period->grades ?? [])->filter(fn ($g) => filled($g['subject'] ?? null))->values();
            $totalScore = $grades->sum(fn ($g) => (float) ($g['score'] ?? 0));
            $avgScore = $grades->count() > 0 ? round($totalScore / $grades->count(), 2) : null;
            $ekskuls = collect($period->extracurriculars ?? [])->filter(fn ($e) => filled($e['name'] ?? null))->values();
            $periodKelas = $period->rombel?->kelas?->nama_kelas ?? $kelasNama;
        @endphp
        <div class="page-break">
            @include('pdf.partials.student-master-book-header')

            <div class="section">
                <div class="section-title">
                    G. CAPAIAN HASIL BELAJAR SEMESTER &mdash; TAHUN PELAJARAN {{ $period->school_year }} (SEMESTER {{ mb_strtoupper($period->semester) }} &bull; KELAS {{ $periodKelas }})
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 28px; text-align: center;">No.</th>
                            <th>Mata Pelajaran</th>
                            <th style="width: 82px; text-align: center;">Nilai Akhir</th>
                            <th style="width: 140px; text-align: center;">Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($grades as $grade)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="zebra">{{ $grade['subject'] ?? '-' }}</td>
                                <td class="text-center font-bold">{{ isset($grade['score']) ? number_format((float) $grade['score'], 2) : '-' }}</td>
                                <td class="text-center">{{ isset($grade['score']) ? $predicateFor($grade['score']) : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center muted" style="padding: 5mm;">Data nilai mata pelajaran pada semester ini belum diinput.</td>
                            </tr>
                        @endforelse
                        @if($grades->isNotEmpty())
                            <tr class="summary-row">
                                <td colspan="2" class="text-right">Jumlah Nilai / Rata-Rata Capaian Semester</td>
                                <td class="text-center">{{ number_format($totalScore, 2) }}</td>
                                <td class="text-center">Rata-rata: {{ number_format((float) $avgScore, 2) }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="section avoid-break">
                <div class="section-title">KEGIATAN EKSTRAKURIKULER, KEHADIRAN &amp; CATATAN PERKEMBANGAN ({{ $period->school_year }} - {{ mb_strtoupper($period->semester) }})</div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 28px; text-align: center;">No.</th>
                            <th style="width: 34%;">Kegiatan Ekstrakurikuler</th>
                            <th style="width: 18%; text-align: center;">Predikat</th>
                            <th>Keterangan Capaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ekskuls as $activity)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $activity['name'] ?? '-' }}</td>
                                <td class="text-center font-bold">{{ $activity['predicate'] ?: '-' }}</td>
                                <td>{{ $activity['description'] ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center muted">Tidak ada catatan kegiatan ekstrakurikuler pada semester ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <table class="data-table" style="margin-top: 2mm;">
                    <tr>
                        <th style="width: 18%;">Sakit</th>
                        <td style="width: 15%;">{{ $period->sick_days }} hari</td>
                        <th style="width: 18%;">Izin</th>
                        <td style="width: 15%;">{{ $period->permitted_days }} hari</td>
                        <th style="width: 20%;">Tanpa Keterangan</th>
                        <td>{{ $period->absent_days }} hari</td>
                    </tr>
                    <tr>
                        <th>Sikap / Perilaku</th>
                        <td colspan="5"><strong>{{ $period->conduct ?: '-' }}</strong></td>
                    </tr>
                    <tr>
                        <th>Catatan Wali Kelas</th>
                        <td colspan="5">{{ $period->development_notes ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @empty
        <div class="page-break">
            @include('pdf.partials.student-master-book-header')
            <div class="section">
                <div class="section-title">G. CAPAIAN HASIL BELAJAR PER SEMESTER</div>
                <table class="data-table">
                    <tr>
                        <td class="text-center muted" style="padding: 12mm;">
                            Riwayat nilai akademik per semester belum tercatat dalam Buku Induk peserta didik ini.
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endforelse

    {{-- ================================================================= --}}
    {{-- HALAMAN KHUSUS SMK & PENUTUP: PKL, PRESTASI, BK, TAMAT & TTD      --}}
    {{-- ================================================================= --}}
    <div class="page-break">
        @include('pdf.partials.student-master-book-header')

        <div class="section avoid-break">
            <div class="section-title">H. PRAKTIK KERJA LAPANGAN (PKL / PRAKERIN — KHUSUS SMK)</div>
            <table class="data-table">
                <tr>
                    <td class="col-label">Mitra Dunia Usaha / Industri (DUDI)</td>
                    <td><strong>{{ $pklCompany ?: '-' }}</strong></td>
                    <td class="col-label" style="width: 22%;">Periode Pelaksanaan</td>
                    <td style="width: 24%;">{{ $pklPeriod ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="col-label">Alamat Lokasi PKL</td>
                    <td colspan="3">{{ $pklAddress ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="col-label">Pembimbing Industri / Sekolah</td>
                    <td>{{ ($pklMentorIndustri ?: '-') . ' / ' . ($pklMentorSekolah ?: '-') }}</td>
                    <td class="col-label">Nilai / No. Sertifikat</td>
                    <td>{{ ($pklScore ?: '-') . ($pklCert ? ' (' . $pklCert . ')' : '') }}</td>
                </tr>
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">I. CATATAN PRESTASI &amp; BIMBINGAN KONSELING (BK)</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 28px; text-align: center;">No.</th>
                        <th>Nama Prestasi / Penghargaan</th>
                        <th style="width: 105px; text-align: center;">Tanggal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->prestasis ?? [] as $prestasi)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="font-bold">{{ $prestasi->nama_prestasi }}</td>
                            <td class="text-center">{{ $formatDate($prestasi->tanggal) }}</td>
                            <td>{{ $prestasi->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center muted">Belum ada catatan prestasi khusus yang terekam.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <table class="data-table" style="margin-top: 1.8mm;">
                <tr>
                    <td class="col-label">Catatan Bimbingan &amp; Konseling (Guru BK)</td>
                    <td>{{ data_get($additional, 'bk_notes') ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="col-label">Catatan Akhir Wali Kelas</td>
                    <td>{{ $book?->homeroom_notes ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">J. KETERANGAN MENINGGALKAN SEKOLAH &amp; PENELUSURAN TAMATAN</div>
            <table class="data-table">
                <tr>
                    <td class="col-label">Status Akhir Peserta Didik</td>
                    <td><strong>{{ $statusResmi }}</strong></td>
                    <td class="col-label" style="width: 22%;">Tanggal Kelulusan</td>
                    <td style="width: 24%;">{{ $formatDate($book?->graduation_date ?: $student->graduated_at) }}</td>
                </tr>
                <tr>
                    <td class="col-label">Nomor Seri Ijazah SMK</td>
                    <td>{{ $book?->graduation_certificate_number ?: $student->transcriptDiplomaNumber?->diploma_number ?: '-' }}</td>
                    <td class="col-label">Tanggal Mutasi / Keluar</td>
                    <td>{{ $formatDate($book?->transfer_date) }}</td>
                </tr>
                <tr>
                    <td class="col-label">Pindah ke Sekolah &amp; Alasan</td>
                    <td colspan="3">
                        {{ $book?->transfer_destination ? ($book->transfer_destination . ($book->transfer_reason ? ' — Alasan: ' . $book->transfer_reason : '')) : ($book?->transfer_reason ?: '-') }}
                    </td>
                </tr>
                <tr>
                    <td class="col-label">Setelah Tamat (Kuliah / Kerja / Wirausaha)</td>
                    <td colspan="3">
                        @php
                            $pgAct = data_get($additional, 'post_graduation_activity');
                            $pgInst = data_get($additional, 'post_graduation_institution');
                            $pgStart = data_get($additional, 'post_graduation_start_date');
                            $pgInc = data_get($additional, 'post_graduation_income');
                            $pgSummary = array_filter([
                                $pgAct,
                                $pgInst ? ('di ' . $pgInst) : null,
                                $pgStart ? ('Mulai: ' . $pgStart) : null,
                                $pgInc ? ('Ket: ' . $pgInc) : null,
                            ]);
                        @endphp
                        {{ ! empty($pgSummary) ? implode(' • ', $pgSummary) : '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="col-label">Catatan Perkembangan Pendidikan</td>
                    <td colspan="3">{{ data_get($additional, 'education_notes') ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="section avoid-break">
            <div class="section-title">K. DAFTAR ARSIP DOKUMEN LAMPIRAN BUKU INDUK</div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 28px; text-align: center;">No.</th>
                        <th style="width: 24%;">Kategori Dokumen</th>
                        <th>Judul Arsip</th>
                        <th style="width: 30%;">Nama Berkas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($book?->attachments ?? [] as $attachment)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ str($attachment->category)->replace('_', ' ')->title() }}</td>
                            <td>{{ $attachment->title }}</td>
                            <td>{{ $attachment->original_name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center muted">Tidak ada berkas lampiran tambahan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @php
            $legerRows = $legerEntries ?? collect();
        @endphp

        @if($legerRows->isEmpty())
            <div class="section avoid-break">
                <div class="section-title">L. LEGER NILAI RAPOR PER SEMESTER (SUMBER: E-RAPOR SMK)</div>
                <table class="data-table">
                    <tr>
                        <td class="text-center muted" style="padding: 4mm;">
                            Data Leger Nilai e-Rapor per semester belum diunggah oleh Waka Kurikulum untuk peserta didik ini.
                        </td>
                    </tr>
                </table>
            </div>

            <table class="sign-table">
                <tr>
                    <td>
                        <br>Wali Kelas,
                        <div class="sign-space"></div>
                        <strong><u>{{ $rombel?->waliKelas?->name ?: '........................................' }}</u></strong>
                    </td>
                    <td>
                        {{ $city }}, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
                        Mengetahui, Kepala {{ $schoolName }}
                        <div class="sign-space"></div>
                        <strong><u>{{ $principalName ?: '........................................' }}</u></strong><br>
                        <span class="muted">NIP. {{ $principalNip ?: '-' }}</span>
                    </td>
                </tr>
            </table>

            <div class="end-banner">
                &mdash; AKHIR DOKUMEN RESMI BUKU INDUK PESERTA DIDIK &mdash;
            </div>
        @endif
    </div>

    {{-- ================================================================= --}}
    {{-- BAGIAN PALING BAWAH: LEMBAR LEGER NILAI E-RAPOR PER SEMESTER      --}}
    {{-- ================================================================= --}}
    @if(($legerEntries ?? collect())->isNotEmpty())
        <div class="page-break">
            @include('pdf.partials.student-master-book-header')

            <div class="section">
                <div class="section-title">L. LEGER NILAI RAPOR PER SEMESTER (SUMBER: E-RAPOR SMK)</div>

                @foreach($legerEntries as $legerEntry)
                    @php
                        $lBatch = $legerEntry->batch;
                        $lGrades = array_values($legerEntry->grades ?? []);
                        $lChunks = ! empty($lGrades) ? array_chunk($lGrades, 15) : [];
                        $halfCount = (int) ceil(count($lGrades) / 2);
                        $leftGrades = array_slice($lGrades, 0, $halfCount);
                        $rightGrades = array_slice($lGrades, $halfCount);
                        $lEkskuls = collect($legerEntry->extracurriculars ?? []);
                        $fmtScore = function ($val) {
                            if ($val === null || $val === '') {
                                return '-';
                            }
                            $f = (float) $val;
                            return floor($f) == $f ? number_format($f, 0) : number_format($f, 1);
                        };
                    @endphp

                    <div class="leger-box">
                        <div class="leger-box-header">
                            <table>
                                <tr>
                                    <td>
                                        TAHUN PELAJARAN {{ $lBatch->school_year }} &bull; SEMESTER {{ mb_strtoupper($lBatch->semester) }}
                                        &nbsp;|&nbsp; KELAS {{ mb_strtoupper($lBatch->class_name) }}
                                    </td>
                                    <td class="text-right">
                                        Jumlah: {{ $legerEntry->total_score !== null ? number_format((float) $legerEntry->total_score, 0) : '-' }}
                                        &nbsp;&bull;&nbsp;
                                        Rata-rata: {{ $legerEntry->average_score !== null ? number_format((float) $legerEntry->average_score, 2) : '-' }}
                                        @if($legerEntry->class_rank)
                                            &nbsp;&bull;&nbsp; Peringkat: #{{ $legerEntry->class_rank }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        {{-- 1. Strip Matriks Horizontal Leger e-Rapor --}}
                        @foreach($lChunks as $cIdx => $chunk)
                            @php $isLastChunk = ($cIdx === count($lChunks) - 1); @endphp
                            <table class="leger-matrix">
                                <thead>
                                    <tr>
                                        @foreach($chunk as $gItem)
                                            <th>{{ $gItem['code'] }}</th>
                                        @endforeach
                                        @if($isLastChunk)
                                            <th class="stat-head">JML</th>
                                            <th class="stat-head">RATA²</th>
                                            <th class="abs-head">S</th>
                                            <th class="abs-head">I</th>
                                            <th class="abs-head">A</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        @foreach($chunk as $gItem)
                                            <td class="font-bold">{{ $fmtScore($gItem['score'] ?? null) }}</td>
                                        @endforeach
                                        @if($isLastChunk)
                                            <td class="font-bold" style="background-color: #f8fafc;">{{ $legerEntry->total_score !== null ? number_format((float) $legerEntry->total_score, 0) : '-' }}</td>
                                            <td class="font-bold" style="background-color: #f8fafc; color: #1e3a8a;">{{ $legerEntry->average_score !== null ? number_format((float) $legerEntry->average_score, 2) : '-' }}</td>
                                            <td>{{ $legerEntry->sick_days }}</td>
                                            <td>{{ $legerEntry->permitted_days }}</td>
                                            <td>{{ $legerEntry->absent_days }}</td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                        @endforeach

                        {{-- 2. Rincian Kode & Nama Lengkap Mata Pelajaran (2 Kolom Berpasangan) --}}
                        @if($halfCount > 0)
                            <table class="leger-detail">
                                @for($i = 0; $i < $halfCount; $i++)
                                    @php
                                        $lg = $leftGrades[$i] ?? null;
                                        $rg = $rightGrades[$i] ?? null;
                                    @endphp
                                    <tr>
                                        <td style="width: 4%; text-align: center; color: #64748b;">{{ $lg ? ($i + 1) . '.' : '' }}</td>
                                        <td style="width: 9%;" class="leger-code-badge">{{ $lg['code'] ?? '' }}</td>
                                        <td style="width: 30%;">{{ $lg['subject'] ?? '' }}</td>
                                        <td style="width: 7%; text-align: center; font-weight: bold; background-color: #f8fafc;">{{ $lg ? $fmtScore($lg['score'] ?? null) : '' }}</td>

                                        <td style="width: 4%; text-align: center; color: #64748b; border-left: 0.8pt solid #cbd5e1;">{{ $rg ? ($halfCount + $i + 1) . '.' : '' }}</td>
                                        <td style="width: 9%;" class="leger-code-badge">{{ $rg['code'] ?? '' }}</td>
                                        <td style="width: 30%;">{{ $rg['subject'] ?? '' }}</td>
                                        <td style="width: 7%; text-align: center; font-weight: bold; background-color: #f8fafc;">{{ $rg ? $fmtScore($rg['score'] ?? null) : '' }}</td>
                                    </tr>
                                @endfor
                            </table>
                        @endif

                        {{-- 3. Ringkasan Ketidakhadiran & Ekstrakurikuler Semester --}}
                        <div class="leger-meta-footer">
                            <strong>Ketidakhadiran:</strong>
                            Sakit {{ $legerEntry->sick_days }} hari &bull;
                            Izin {{ $legerEntry->permitted_days }} hari &bull;
                            Tanpa Keterangan (Alpa) {{ $legerEntry->absent_days }} hari
                            &nbsp;&nbsp;|&nbsp;&nbsp;
                            <strong>Ekstrakurikuler:</strong>
                            @if($lEkskuls->isNotEmpty())
                                {{ $lEkskuls->map(fn ($ek) => ($ek['name'] ?? '') . ' (' . ($ek['code'] ?? '-') . ' - ' . ($ek['predicate'] ?? '') . ')')->implode(', ') }}
                            @else
                                -
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <table class="sign-table">
                <tr>
                    <td>
                        <br>Wali Kelas,
                        <div class="sign-space"></div>
                        <strong><u>{{ $rombel?->waliKelas?->name ?: '........................................' }}</u></strong>
                    </td>
                    <td>
                        {{ $city }}, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
                        Mengetahui, Kepala {{ $schoolName }}
                        <div class="sign-space"></div>
                        <strong><u>{{ $principalName ?: '........................................' }}</u></strong><br>
                        <span class="muted">NIP. {{ $principalNip ?: '-' }}</span>
                    </td>
                </tr>
            </table>

            <div class="end-banner">
                &mdash; AKHIR DOKUMEN RESMI BUKU INDUK PESERTA DIDIK &mdash;
            </div>
        </div>
    @endif

    {{-- LAMPIRAN GAMBAR PENDUKUNG (AKTA / KK / IJAZAH / SERTIFIKAT) --}}
    @foreach($imageAttachments as $attachment)
        <div class="attachment-page">
            @include('pdf.partials.student-master-book-header')
            <div class="section-title">LAMPIRAN ARSIP: {{ mb_strtoupper($attachment->title) }} ({{ mb_strtoupper(str_replace('_', ' ', $attachment->category)) }})</div>
            <p class="muted" style="margin-bottom: 3mm; font-size: 8pt;">Berkas: {{ $attachment->original_name }}</p>
            <img src="{{ $attachment->data_uri }}" alt="{{ $attachment->title }}">
        </div>
    @endforeach
</body>
</html>
