<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor PKL - {{ $schoolName }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 16mm 15mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 9pt;
            color: #111111;
            line-height: 1.3;
        }
        .rapor-page {
            position: relative;
            min-height: 263mm;
        }
        .page-break {
            page-break-before: always;
        }

        /* Header Judul Tengah */
        .title-block {
            text-align: center;
            margin-bottom: 6.5mm;
        }
        .title-school {
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            line-height: 1.35;
        }
        .title-year {
            font-size: 10pt;
            font-weight: bold;
            line-height: 1.35;
        }

        /* Tabel Identitas Atas (Tanpa Border) */
        table.meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4mm;
        }
        table.meta-table td {
            border: 0;
            padding: 1.25mm 1mm;
            font-size: 9pt;
            vertical-align: top;
        }
        table.meta-table td.meta-label {
            width: 24%;
        }
        table.meta-table td.meta-colon {
            width: 2%;
        }
        table.meta-table td.meta-value {
            width: 74%;
        }

        /* Tabel Utama Tujuan Pembelajaran */
        table.tp-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5mm;
        }
        table.tp-table th,
        table.tp-table td {
            border: 0.75pt solid #111111;
            padding: 2mm 2.4mm;
            font-size: 8.8pt;
            vertical-align: top;
            line-height: 1.28;
        }
        table.tp-table th {
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            padding: 2.3mm 2mm;
        }
        table.tp-table td.col-tp {
            width: 41%;
        }
        table.tp-table td.col-skor {
            width: 8%;
            text-align: center;
        }
        table.tp-table td.col-desc {
            width: 51%;
        }

        /* Kotak Catatan */
        table.note-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4.8mm;
        }
        table.note-table td {
            border: 0.75pt solid #111111;
            padding: 2mm 2.4mm;
            font-size: 8.8pt;
            line-height: 1.3;
        }

        /* Tabel Ketidakhadiran */
        table.absence-table {
            width: 43%;
            border-collapse: collapse;
            margin-bottom: 8.5mm;
        }
        table.absence-table td {
            border: 0.75pt solid #111111;
            padding: 1.5mm 2.4mm;
            font-size: 8.8pt;
        }

        /* Blok Tanda Tangan */
        table.sign-table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        table.sign-table td {
            border: 0;
            vertical-align: top;
            font-size: 9pt;
            line-height: 1.32;
        }
        table.sign-table td.sign-left {
            width: 57%;
            padding-left: 1mm;
        }
        table.sign-table td.sign-right {
            width: 43%;
        }
        .sign-spacer {
            height: 20mm;
        }
        .sign-name {
            text-decoration: underline;
        }

        /* Footer Bawah Persis e-Rapor SMK */
        .bottom-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 0.75pt solid #111111;
            padding-top: 1.2mm;
        }
        .bottom-footer table {
            width: 100%;
            border-collapse: collapse;
        }
        .bottom-footer td {
            border: 0;
            padding: 0;
            font-size: 7.4pt;
            font-weight: bold;
            font-style: italic;
            color: #000000;
        }
    </style>
</head>
<body>
    @php
        $fmtDate = function ($date) {
            if (! $date) return '-';
            try {
                $c = $date instanceof \Carbon\CarbonInterface ? $date->copy() : \Carbon\Carbon::parse($date);
                return $c->locale('id')->translatedFormat('j F Y');
            } catch (\Throwable $e) {
                return '-';
            }
        };
    @endphp

    @foreach($pages as $pageIndex => $entry)
        @php
            /** @var \App\Models\MasterSiswa $siswa */
            $siswa = $entry['siswa'];
            /** @var \App\Models\PrakerinRapor $rapor */
            $rapor = $entry['rapor'];

            $namaSiswaUpper = mb_strtoupper((string) $siswa->nama_lengkap);
            $kelasText = $rapor->kelas ?: '-';
            $mulaiText = $fmtDate($rapor->tanggal_mulai);
            $selesaiText = $fmtDate($rapor->tanggal_selesai);
            $kotaText = $rapor->kota_rapor ?: 'Pringsewu';
            $tglRaporText = $fmtDate($rapor->tanggal_rapor ?: now());
            $items = !empty($rapor->items) ? $rapor->items : \App\Models\PrakerinRapor::defaultItems();
            $footerRight = $rapor->footer_right_text ?: \App\Models\PrakerinRapor::DEFAULT_FOOTER_RIGHT;
        @endphp

        <div class="rapor-page {{ $pageIndex > 0 ? 'page-break' : '' }}">
            {{-- Judul Sekolah & Tahun Ajaran --}}
            <div class="title-block">
                <div class="title-school">{{ mb_strtoupper($schoolName) }}</div>
                <div class="title-year">Tahun Ajaran {{ $rapor->tahun_ajaran ?: '-' }}</div>
            </div>

            {{-- Blok Identitas Peserta Didik & PKL --}}
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Nama Peserta Didik</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $namaSiswaUpper }}</td>
                </tr>
                <tr>
                    <td class="meta-label">NISN</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->nisn ?: ($siswa->dapodik?->nisn ?: '-') }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Kelas</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $kelasText }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Program Keahlian</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->program_keahlian ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Konsentrasi Keahlian</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->konsentrasi_keahlian ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Tempat PKL</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->tempat_pkl ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Tanggal PKL</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">
                        Mulai : {{ $mulaiText }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Selesai : {{ $selesaiText }}
                    </td>
                </tr>
                <tr>
                    <td class="meta-label">Nama Instruktur</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->nama_instruktur ?: '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Nama Pembimbing</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ $rapor->nama_pembimbing ?: '-' }}</td>
                </tr>
            </table>

            {{-- Tabel Tujuan Pembelajaran, Skor, Deskripsi --}}
            <table class="tp-table">
                <thead>
                    <tr>
                        <th style="width: 41%;">Tujuan Pembelajaran</th>
                        <th style="width: 8%;">Skor</th>
                        <th style="width: 51%;">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $row)
                        <tr>
                            <td class="col-tp">{{ $row['tujuan_pembelajaran'] ?? '-' }}</td>
                            <td class="col-skor">{{ ($row['skor'] ?? '') !== '' && $row['skor'] !== null ? $row['skor'] : '-' }}</td>
                            <td class="col-desc">{{ $row['deskripsi'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Kotak Catatan --}}
            <table class="note-table">
                <tr>
                    <td>
                        Catatan:<br>
                        {{ $rapor->catatan ?: '-' }}
                    </td>
                </tr>
            </table>

            {{-- Tabel Ketidakhadiran --}}
            <table class="absence-table">
                <tr>
                    <td colspan="2">Ketidakhadiran</td>
                </tr>
                <tr>
                    <td style="width: 63%;">Sakit</td>
                    <td style="width: 37%;">: {{ (int) $rapor->sakit }} hari</td>
                </tr>
                <tr>
                    <td>Ijin</td>
                    <td>: {{ (int) $rapor->izin }} hari</td>
                </tr>
                <tr>
                    <td>Tanpa Keterangan</td>
                    <td>: {{ (int) $rapor->tanpa_keterangan }} hari</td>
                </tr>
            </table>

            {{-- Tanda Tangan Wali Kelas & Kepala Sekolah --}}
            <table class="sign-table">
                <tr>
                    <td class="sign-left">
                        <br>
                        Wali Kelas
                        <div class="sign-spacer"></div>
                        <span class="sign-name">{{ $rapor->wali_kelas_nama ?: '........................................' }}</span><br>
                        NIP.{{ $rapor->wali_kelas_nip ? ' ' . $rapor->wali_kelas_nip : '' }}
                    </td>
                    <td class="sign-right">
                        {{ $kotaText }}, {{ $tglRaporText }}<br>
                        Kepala Sekolah
                        <div class="sign-spacer"></div>
                        <span class="sign-name">{{ $rapor->kepala_sekolah_nama ?: '........................................' }}</span><br>
                        NIP.{{ $rapor->kepala_sekolah_nip ? ' ' . $rapor->kepala_sekolah_nip : '' }}
                    </td>
                </tr>
            </table>

            {{-- Footer Bawah --}}
            <div class="bottom-footer">
                <table>
                    <tr>
                        <td style="width: 44%; text-align: left;">{{ $namaSiswaUpper }} - {{ $kelasText }}</td>
                        <td style="width: 12%; text-align: center;">1</td>
                        <td style="width: 44%; text-align: right;">{{ $footerRight }}</td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach
</body>
</html>
