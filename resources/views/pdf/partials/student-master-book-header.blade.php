<div class="running-header">
    <table>
        <tr>
            <td style="width: 62%;">
                <div class="rh-title">BUKU INDUK PESERTA DIDIK &mdash; {{ mb_strtoupper($schoolName) }}</div>
                <div class="rh-sub">NPSN: {{ $npsn ?: '-' }} &bull; Dokumen Arsip Resmi Satuan Pendidikan</div>
            </td>
            <td style="width: 38%; text-align: right;">
                <div class="rh-student">{{ mb_strtoupper($student->nama_lengkap) }}</div>
                <div class="rh-sub">NIS: <strong>{{ $student->nis }}</strong> &bull; NISN: <strong>{{ $student->dapodik?->nisn ?: '-' }}</strong></div>
            </td>
        </tr>
    </table>
</div>
