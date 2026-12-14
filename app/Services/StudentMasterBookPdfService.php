<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\MasterSiswa;
use App\Models\Rombel;
use App\Models\StudentMasterBookAttachment;
use App\Models\TranscriptConfig;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader\StreamReader;
use Throwable;

class StudentMasterBookPdfService
{
    public function studentPacket(MasterSiswa $student, ?Rombel $rombel = null): string
    {
        $student->loadMissing([
            'dapodik',
            'penempatan.industri',
            'penempatan.guruPembimbing',
            'prestasis',
            'transcriptDiplomaNumber',
            'masterBook.periods.rombel.kelas',
            'masterBook.attachments',
            'eraporLegerEntries.batch.uploader',
            'rombels.kelas',
            'rombels.tahunPelajaran',
            'rombels.waliKelas',
        ]);

        if (! $rombel) {
            $rombel = $student->rombels->sortByDesc('id')->first();
        }

        $viewData = $this->viewData($student, $rombel);
        $pdf = Pdf::loadView('pdf.student-master-book', $viewData)
            ->setPaper('a4', 'portrait');

        $dompdf = $pdf->getDomPDF();
        $dompdf->render();

        $footerLeft = sprintf(
            'Buku Induk Peserta Didik  |  %s (%s - %s)',
            $viewData['schoolName'],
            $student->nis,
            $student->nama_lengkap
        );

        $dompdf->getCanvas()->page_script(function (int $pageNumber, int $pageCount, $canvas, $fontMetrics) use ($footerLeft) {
            if ($pageNumber <= 1) {
                return;
            }

            $width = $canvas->get_width();
            $height = $canvas->get_height();
            $leftX = 51.02;            // 18mm left margin (binding side)
            $rightX = $width - 42.52;  // 15mm right margin
            $lineY = $height - 32.0;

            $lineColor = [0.796, 0.835, 0.882]; // #cbd5e1
            $textColor = [0.392, 0.455, 0.545]; // #64748b
            $font = $fontMetrics->getFont('Helvetica', 'normal');
            $fontSize = 7.2;

            $canvas->line($leftX, $lineY, $rightX, $lineY, $lineColor, 0.6);
            $canvas->text($leftX, $lineY + 5.0, $footerLeft, $font, $fontSize, $textColor);

            $rightText = "Halaman {$pageNumber} dari {$pageCount}";
            $rightWidth = $fontMetrics->getTextWidth($rightText, $font, $fontSize);
            $canvas->text($rightX - $rightWidth, $lineY + 5.0, $rightText, $font, $fontSize, $textColor);
        });

        $mainPdf = $dompdf->output();

        $pdfAttachments = $student->masterBook?->attachments
            ->filter(fn (StudentMasterBookAttachment $item) => $item->mime_type === 'application/pdf')
            ->filter(fn (StudentMasterBookAttachment $item) => Storage::exists($item->file_path))
            ->values() ?? collect();

        if ($pdfAttachments->isEmpty()) {
            return $mainPdf;
        }

        $sources = [$mainPdf];
        foreach ($pdfAttachments as $attachment) {
            $sources[] = Storage::get($attachment->file_path);
        }

        return $this->merge($sources);
    }

    public function classPacket(Rombel $rombel): string
    {
        return $this->merge($rombel->siswa->map(
            fn (MasterSiswa $student) => $this->studentPacket($student, $rombel)
        )->all());
    }

    private function viewData(MasterSiswa $student, ?Rombel $rombel): array
    {
        $config = TranscriptConfig::first();
        $appSetting = AppSetting::first();

        $kepsek = AppSetting::resolveKepalaSekolah();
        $rawPrincipalName = $kepsek?->masterGuru?->nama_lengkap
            ?? $kepsek?->name
            ?? $config?->principal_name
            ?? 'Kepala Sekolah';
        $principalName = AppSetting::formatKepalaSekolahName($rawPrincipalName, $appSetting?->principal_title);
        $principalNip = $kepsek?->nip
            ?? $kepsek?->masterGuru?->dapodikGuru?->nip
            ?? $kepsek?->masterGuru?->nuptk
            ?? $config?->principal_nip
            ?? '-';

        $schoolName = $config?->school_name
            ?: ($appSetting?->school_name ?: 'SMK Telkom Lampung');

        $city = trim((string) ($appSetting?->kartu_akses_kota ?? '')) ?: 'Pringsewu';

        $attachments = $student->masterBook?->attachments ?? collect();

        // Cari foto siswa (prioritas: lampiran kategori foto -> master_siswa.foto)
        $studentPhotoDataUri = $this->resolveStudentPhotoDataUri($student, $attachments);
        $schoolLogoDataUri = $this->resolveSchoolLogoDataUri($appSetting);

        // Lampiran gambar (selain pas foto utama jika hanya pas foto)
        $imageAttachments = $attachments
            ->filter(fn (StudentMasterBookAttachment $item) => str_starts_with($item->mime_type, 'image/') && $item->category !== 'foto')
            ->filter(fn (StudentMasterBookAttachment $item) => Storage::exists($item->file_path))
            ->map(function (StudentMasterBookAttachment $item) {
                $content = Storage::get($item->file_path);
                $item->data_uri = 'data:' . $item->mime_type . ';base64,' . base64_encode($content);

                return $item;
            })
            ->values();

        $legerEntries = ($student->eraporLegerEntries ?? collect())
            ->filter(fn ($entry) => $entry->batch !== null)
            ->sortBy(fn ($entry) => sprintf(
                '%s-%d',
                $entry->batch->school_year,
                strtolower((string) $entry->batch->semester) === 'genap' ? 2 : 1
            ))
            ->values();

        return [
            'student' => $student,
            'book' => $student->masterBook,
            'rombel' => $rombel,
            'legerEntries' => $legerEntries,
            'schoolName' => $schoolName,
            'schoolAddress' => $appSetting?->address ?: 'Jl. Raya Gadingrejo, Kab. Pringsewu, Provinsi Lampung',
            'schoolPhone' => $appSetting?->phone,
            'schoolEmail' => $appSetting?->email,
            'npsn' => $config?->npsn ?: '69899794',
            'city' => $city,
            'principalName' => $principalName,
            'principalNip' => $principalNip,
            'schoolLogoDataUri' => $schoolLogoDataUri,
            'studentPhotoDataUri' => $studentPhotoDataUri,
            'imageAttachments' => $imageAttachments,
        ];
    }

    private function resolveSchoolLogoDataUri(?AppSetting $appSetting): ?string
    {
        if ($appSetting?->logo && Storage::disk('public')->exists($appSetting->logo)) {
            $raw = Storage::disk('public')->get($appSetting->logo);
            $mime = Storage::disk('public')->mimeType($appSetting->logo) ?: 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        $candidates = [
            public_path('images/teaching-module/smk-telkom-lampung.png'),
            public_path('images/kartu-akses/smk-telkom-lampung-color.png'),
            public_path('images/kartu-akses/telkom-schools-new.png'),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                $raw = file_get_contents($path);
                $mime = mime_content_type($path) ?: 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode($raw);
            }
        }

        return null;
    }

    private function resolveStudentPhotoDataUri(MasterSiswa $student, $attachments): ?string
    {
        $fotoAttachment = $attachments
            ->where('category', 'foto')
            ->first(fn (StudentMasterBookAttachment $item) => str_starts_with($item->mime_type, 'image/') && Storage::exists($item->file_path));

        if ($fotoAttachment) {
            $raw = Storage::get($fotoAttachment->file_path);
            return 'data:' . $fotoAttachment->mime_type . ';base64,' . base64_encode($raw);
        }

        if ($student->foto && Storage::disk('public')->exists($student->foto)) {
            $raw = Storage::disk('public')->get($student->foto);
            $mime = Storage::disk('public')->mimeType($student->foto) ?: 'image/jpeg';
            return 'data:' . $mime . ';base64,' . base64_encode($raw);
        }

        return null;
    }

    private function merge(array $sources): string
    {
        $previousErrorReporting = error_reporting(error_reporting() & ~E_DEPRECATED & ~E_USER_DEPRECATED);

        try {
            $merged = new Fpdi;

            foreach ($sources as $source) {
                try {
                    $pageCount = $merged->setSourceFile(StreamReader::createByString($source));
                    for ($page = 1; $page <= $pageCount; $page++) {
                        $template = $merged->importPage($page);
                        $size = $merged->getTemplateSize($template);
                        $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                        $merged->AddPage($orientation, [$size['width'], $size['height']]);
                        $merged->useTemplate($template);
                    }
                } catch (Throwable) {
                    // Lampiran PDF yang terenkripsi/tidak didukung dilewati agar cetak utama tetap berhasil.
                }
            }

            return $merged->Output('S');
        } finally {
            error_reporting($previousErrorReporting);
        }
    }
}
