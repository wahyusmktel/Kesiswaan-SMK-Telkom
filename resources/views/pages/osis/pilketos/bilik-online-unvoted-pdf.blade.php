<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Siswa Belum Memilih - {{ $kelas }}</title>
    <style>
        @page { margin: 18mm 16mm 18mm 16mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #0f172a;
            line-height: 1.45;
        }
        .header {
            border-bottom: 2.5px solid #be123c;
            padding-bottom: 10px;
            margin-bottom: 14px;
            text-align: center;
        }
        .school-name {
            font-size: 10pt;
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title {
            font-size: 14pt;
            font-weight: bold;
            color: #be123c;
            margin: 3px 0 2px 0;
        }
        .doc-subtitle {
            font-size: 9.5pt;
            color: #334155;
        }
        .access-box {
            background-color: #fff1f2;
            border: 1.5px solid #fda4af;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
        }
        .access-title {
            font-size: 9pt;
            font-weight: bold;
            color: #9f1239;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .access-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .access-grid td {
            padding: 2px 4px;
            font-size: 9.5pt;
            vertical-align: top;
        }
        .access-label {
            width: 120px;
            font-weight: bold;
            color: #475569;
        }
        .code-badge {
            display: inline-block;
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
            color: #78350f;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 12pt;
            font-weight: bold;
            padding: 2px 10px;
            letter-spacing: 2px;
        }
        .link-text {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 9.5pt;
            color: #1d4ed8;
            font-weight: bold;
        }
        .guide-note {
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px dashed #fda4af;
            font-size: 8.5pt;
            color: #475569;
        }
        .meta-bar {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .meta-bar td {
            padding: 7px 10px;
            font-size: 9pt;
            border-right: 1px solid #cbd5e1;
            text-align: center;
        }
        .meta-bar td:last-child { border-right: none; }
        .meta-label {
            display: block;
            font-size: 7.5pt;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }
        .meta-value {
            display: block;
            font-size: 10.5pt;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        .meta-value.rose { color: #be123c; }
        .meta-value.emerald { color: #047857; }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        table.data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 9pt;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #1e293b;
        }
        table.data-table td {
            padding: 6px 8px;
            font-size: 9.5pt;
            border: 1px solid #cbd5e1;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-center { text-align: center; }
        .nis-cell {
            font-family: DejaVu Sans Mono, monospace;
            font-weight: bold;
            color: #0f172a;
            font-size: 10pt;
        }
        .done-box {
            text-align: center;
            padding: 24px 16px;
            background-color: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 10px;
        }
        .footer {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 8pt;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
@php
    $isStaff = $isStaff ?? false;
    $entityTitle = $isStaff ? strtoupper($kelas) : 'SISWA';
    $groupLabel = $isStaff ? 'Unit / Kelompok' : 'Kelas';
    $totalLabel = $isStaff ? 'Total Pemilih' : 'Total Siswa';
    $idColLabel = $isStaff ? 'NIP / ID' : 'NIS';
    $nameColLabel = $isStaff ? 'Nama Lengkap Guru / Pegawai' : 'Nama Lengkap Siswa';
@endphp
<body>
    <div class="header">
        <div class="school-name">{{ $appSetting?->nama_sekolah ?? 'SMK Telkom Lampung' }}</div>
        <div class="doc-title">DAFTAR {{ $entityTitle }} BELUM MEMILIH &mdash; VOTING ONLINE PILKETOS</div>
        <div class="doc-subtitle">
            {{ $groupLabel }}: <strong>{{ $kelas }}</strong> &bull; {{ $periode?->nama_periode ?? 'Pemilihan Ketua & Wakil Ketua OSIS' }}
        </div>
    </div>

    <div class="access-box">
        <div class="access-title">Panduan &amp; Akses Bilik Online (Voting Mandiri)</div>
        <table class="access-grid">
            <tr>
                <td class="access-label">Link Voting Online</td>
                <td>: <span class="link-text">{{ $onlineUrl }}</span></td>
            </tr>
            <tr>
                <td class="access-label">Kode Akses</td>
                <td>: <span class="code-badge">{{ $onlineCode }}</span></td>
            </tr>
        </table>
        <div class="guide-note">
            <strong>Cara Memilih:</strong> (1) Buka link di atas melalui HP/Laptop, (2) Masukkan <strong>Kode Akses</strong> dan <strong>{{ $idColLabel }}</strong> Anda yang tertera pada tabel di bawah ini, (3) Pilih pasangan calon dan konfirmasi suara. Berlaku 1x pilih.
        </div>
    </div>

    <table class="meta-bar">
        <tr>
            <td>
                <span class="meta-label">{{ $groupLabel }}</span>
                <span class="meta-value">{{ $kelas }}</span>
            </td>
            <td>
                <span class="meta-label">{{ $totalLabel }}</span>
                <span class="meta-value">{{ $totalSiswa }}</span>
            </td>
            <td>
                <span class="meta-label">Sudah Memilih</span>
                <span class="meta-value emerald">{{ $sudahCount }}</span>
            </td>
            <td>
                <span class="meta-label">Belum Memilih</span>
                <span class="meta-value rose">{{ $belumCount }}</span>
            </td>
        </tr>
    </table>

    @if($unvotedStudents->isEmpty())
        <div class="done-box">
            Seluruh {{ $isStaff ? strtolower($kelas) : 'siswa kelas ' . $kelas }} telah menggunakan hak pilihnya (100% partisipasi). Terima kasih!
        </div>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 36px;">No</th>
                    <th style="width: 145px;">{{ $idColLabel }}</th>
                    <th>{{ $nameColLabel }}</th>
                    @if($isStaff)
                        <th class="text-center" style="width: 75px;">Kategori</th>
                    @else
                        <th class="text-center" style="width: 48px;">L/P</th>
                    @endif
                    <th class="text-center" style="width: 110px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($unvotedStudents as $idx => $s)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="nis-cell">{{ $s->nis }}</td>
                        <td><strong>{{ $s->nama_pemilih }}</strong></td>
                        @if($isStaff)
                            <td class="text-center">{{ $s->kelas ?: ucfirst((string) $s->tipe_pemilih) }}</td>
                        @else
                            <td class="text-center">{{ $s->jenis_kelamin ?: '-' }}</td>
                        @endif
                        <td class="text-center" style="color: #be123c; font-weight: bold;">Belum Memilih</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dicetak otomatis oleh Sistem Informasi Kesiswaan &bull; Data per {{ now()->format('d/m/Y H:i') }} WIB
    </div>
</body>
</html>
