<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Penanganan Laporan Aset - {{ $report->ticket_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 15mm 20mm 15mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1F2937;
            font-size: 9.5px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .iso-header {
            width: 100%;
            border: 1.5px solid #111827;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .iso-header td {
            border: 1px solid #111827;
            padding: 5px 7px;
            vertical-align: middle;
        }
        .iso-logo-cell {
            width: 15%;
            text-align: center;
        }
        .iso-title-cell {
            width: 52%;
            text-align: center;
            font-weight: bold;
        }
        .iso-meta-label {
            width: 14%;
            font-size: 8px;
            background-color: #F3F4F6;
            color: #374151;
        }
        .iso-meta-value {
            width: 19%;
            font-size: 8px;
            font-weight: bold;
            color: #111827;
        }

        .doc-heading {
            text-align: center;
            margin: 12px 0 14px 0;
        }
        .doc-heading h1 {
            margin: 0;
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .doc-heading .ticket {
            margin-top: 3px;
            font-size: 9.5px;
            font-weight: bold;
            color: #374151;
        }

        .sec-title {
            font-size: 9.5px;
            font-weight: bold;
            color: #111827;
            text-transform: uppercase;
            background-color: #E5E7EB;
            border: 1px solid #9CA3AF;
            border-bottom: none;
            padding: 5px 8px;
            margin-top: 12px;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.info-table td {
            border: 1px solid #9CA3AF;
            padding: 5px 8px;
            vertical-align: top;
            font-size: 9px;
        }
        table.info-table td.lbl {
            width: 28%;
            background-color: #F9FAFB;
            font-weight: bold;
            color: #374151;
        }

        .notes-box {
            border: 1px solid #9CA3AF;
            background-color: #F9FAFB;
            padding: 8px 10px;
            min-height: 44px;
            font-size: 9px;
            white-space: pre-line;
        }

        .photo-box {
            border: 1px solid #9CA3AF;
            padding: 8px;
            text-align: center;
            background-color: #FFFFFF;
            margin-bottom: 10px;
        }
        .photo-box img {
            max-width: 240px;
            max-height: 155px;
            border: 1px solid #D1D5DB;
        }

        .sign-wrapper {
            margin-top: 22px;
            page-break-inside: avoid;
        }
        .sign-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sign-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 4px 10px;
            font-size: 9px;
            color: #111827;
        }
        .sign-space {
            height: 58px;
        }
        .sign-qr {
            margin: 5px auto 3px;
            text-align: center;
        }
        .sign-qr img {
            width: 66px;
            height: 66px;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            font-size: 9.5px;
        }
        .sign-nip {
            font-size: 8px;
            color: #374151;
            margin-top: 2px;
        }
        .sign-footer {
            position: fixed;
            bottom: -13mm;
            left: 0;
            right: 0;
            font-size: 7.5px;
            color: #4B5563;
            border-top: 1px solid #D1D5DB;
            padding-top: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- ISO Header SMK Telkom Lampung -->
    <table class="iso-header">
        <tr>
            <td rowspan="3" class="iso-logo-cell">
                @if($brandLogo)
                    <img src="{{ $brandLogo }}" style="width: 44px; height: auto;">
                @else
                    <div style="font-weight: bold; font-size: 9px;">LOGO</div>
                @endif
            </td>
            <td rowspan="2" class="iso-title-cell">
                <div style="font-size: 12.5px; margin-bottom: 2px;">SMK TELKOM LAMPUNG</div>
                <div style="font-size: 7.5px; font-weight: normal; line-height: 1.25;">
                    Jl. Raya Gadingrejo, RT001/RW002 Gadingrejo Timur,<br>
                    Kec. Gadingrejo, Kab. Pringsewu, Lampung 35374
                </div>
            </td>
            <td class="iso-meta-label">No. Dokumen</td>
            <td class="iso-meta-value">SAR-FR-BA-{{ str_pad((string) $report->id, 4, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td class="iso-meta-label">No. Revisi</td>
            <td class="iso-meta-value">00</td>
        </tr>
        <tr>
            <td class="iso-title-cell" style="font-size: 8.5px; padding: 3px;">
                FORM BERITA ACARA PENANGANAN &amp; TINDAK LANJUT LAPORAN ASET
            </td>
            <td class="iso-meta-label">Tanggal</td>
            <td class="iso-meta-value">{{ $signedAt->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <div class="doc-heading">
        <h1>Berita Acara Tindak Lanjut Laporan Aset</h1>
        <div class="ticket">Nomor Tiket: {{ $report->ticket_number }}</div>
    </div>

    <p style="margin: 0 0 8px 0; text-align: justify;">
        Pada hari ini <strong>{{ $signedAt->locale('id')->isoFormat('dddd') }}</strong>, tanggal <strong>{{ $signedAt->locale('id')->isoFormat('D MMMM Y') }}</strong>, telah dilakukan pemeriksaan, verifikasi, dan tindak lanjut oleh <strong>Unit Sarana Prasarana (Sarpras) SMK Telkom Lampung</strong> terhadap laporan kerusakan/kondisi aset dengan rincian sebagai berikut:
    </p>

    <!-- I. Data Laporan Masuk -->
    <div class="sec-title">I. Identitas Laporan Masuk</div>
    <table class="info-table">
        <tr>
            <td class="lbl">Nomor Tiket / Tanggal Lapor</td>
            <td><strong>{{ $report->ticket_number }}</strong> &middot; {{ $report->created_at?->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB</td>
        </tr>
        <tr>
            <td class="lbl">Nama Pelapor</td>
            <td>
                <strong>{{ $report->reporter_name }}</strong>
                ({{ str_replace('_', ' / ', ucfirst($report->reporter_type ?? 'warga sekolah')) }})
                @if($report->reporter_identifier) &middot; ID: {{ $report->reporter_identifier }} @endif
                @if($report->contact) &middot; Kontak: {{ $report->contact }} @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">Lokasi Gedung &amp; Ruangan</td>
            <td>
                {{ $report->location?->name ?? '-' }}
                @if($report->location?->building) &mdash; {{ $report->location->building->name }} @endif
                @if($report->location?->floor) (Lantai {{ $report->location->floor }}) @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">Nama Aset / Fasilitas</td>
            <td><strong>{{ $report->asset_name }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Kategori &amp; Tingkat Urgensi</td>
            <td>
                {{ \App\Models\AssetReport::CATEGORIES[$report->category] ?? ucfirst((string) $report->category) }}
                &middot; Urgensi: <strong>{{ strtoupper((string) $report->urgency) }}</strong>
            </td>
        </tr>
        <tr>
            <td class="lbl">Deskripsi Laporan / Kerusakan</td>
            <td style="white-space: pre-line;">{{ $report->description }}</td>
        </tr>
    </table>

    <!-- II. Hasil Tindak Lanjut Petugas -->
    <div class="sec-title">II. Hasil Penanganan &amp; Tindak Lanjut Petugas</div>
    <table class="info-table" style="margin-bottom: 0;">
        <tr>
            <td class="lbl">Status Penanganan Akhir</td>
            <td><strong>{{ \App\Models\AssetReport::STATUSES[$report->status] ?? strtoupper((string) $report->status) }}</strong></td>
        </tr>
        <tr>
            <td class="lbl">Petugas Penanganan</td>
            <td>{{ $report->handler?->name ?? ($signer?->name ?? '-') }}</td>
        </tr>
        <tr>
            <td class="lbl">Waktu Ditangani</td>
            <td>{{ $report->handled_at ? $report->handled_at->locale('id')->isoFormat('D MMMM Y, HH:mm') . ' WIB' : '-' }}</td>
        </tr>
        @if($report->completed_at)
        <tr>
            <td class="lbl">Waktu Selesai</td>
            <td>{{ $report->completed_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB</td>
        </tr>
        @endif
        <tr>
            <td class="lbl">Catatan Tindak Lanjut Petugas</td>
            <td style="white-space: pre-line;">{{ $report->admin_notes ?: 'Telah dilakukan verifikasi dan tindak lanjut sesuai prosedur Unit Sarpras.' }}</td>
        </tr>
    </table>

    @if($photoDataUri)
        <div class="sec-title">III. Lampiran Eviden Foto Kondisi</div>
        <div class="photo-box">
            <img src="{{ $photoDataUri }}" alt="Foto Kondisi Aset">
        </div>
    @endif

    <p style="margin: 10px 0 0 0; text-align: justify;">
        Demikian Berita Acara penanganan laporan aset ini dibuat dengan sebenar-benarnya sebagai dokumen eviden kelengkapan standar mutu ISO SMK Telkom Lampung untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- Footer Verifikasi Digital di Paling Bawah Halaman -->
    @if(($document && $verificationUrl) || ($principalDocument && $principalVerificationUrl))
        <div class="sign-footer">
            <strong>*)</strong> Dokumen ini ditandatangani secara digital ({{ ($document ?? $principalDocument)->document_type }}). Verifikasi keaslian dokumen:
            @if($principalDocument && $principalVerificationUrl)
                <div>Kepala Sekolah: <strong>{{ $principalVerificationUrl }}</strong></div>
            @endif
            @if($document && $verificationUrl)
                <div>KAUR SARPRA: <strong>{{ $verificationUrl }}</strong></div>
            @endif
        </div>
    @endif

    <!-- Blok Tanda Tangan -->
    <div class="sign-wrapper">
        <table class="sign-table">
            <tr>
                <td>
                    <div>&nbsp;</div>
                    <div>Mengetahui,</div>
                    <div>Kepala {{ $schoolName ?? 'SMK Telkom Lampung' }}</div>
                    @if(!empty($principalSignatureQr))
                        <div class="sign-qr"><img src="{{ $principalSignatureQr }}" alt="QR Tanda Tangan Digital Kepala Sekolah"></div>
                    @else
                        <div class="sign-space"></div>
                    @endif
                    <div class="sign-name">{{ $principalName ?? 'Kepala Sekolah' }}</div>
                    @if(!empty($principalNip))
                        <div class="sign-nip">NIP. {{ $principalNip }}</div>
                    @endif
                </td>
                <td>
                    <div>{{ $city ?? 'Pringsewu' }}, {{ $signedAt->locale('id')->isoFormat('D MMMM Y') }}</div>
                    <div>&nbsp;</div>
                    <div>{{ $signerRoleLabel ?? 'KAUR SARPRA' }}</div>
                    @if(!empty($signatureQr))
                        <div class="sign-qr"><img src="{{ $signatureQr }}" alt="QR Tanda Tangan Digital KAUR SARPRA"></div>
                    @else
                        <div class="sign-space"></div>
                    @endif
                    <div class="sign-name">{{ $signerName ?? ($signer?->name ?? 'KAUR SARPRA') }}</div>
                    @if(!empty($signerNip))
                        <div class="sign-nip">NIP. {{ $signerNip }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
