<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrakerinRapor extends Model
{
    protected $table = 'prakerin_rapors';

    protected $fillable = [
        'master_siswa_id',
        'prakerin_penempatan_id',
        'tahun_ajaran',
        'nisn',
        'kelas',
        'program_keahlian',
        'konsentrasi_keahlian',
        'tempat_pkl',
        'tanggal_mulai',
        'tanggal_selesai',
        'nama_instruktur',
        'nama_pembimbing',
        'items',
        'catatan',
        'sakit',
        'izin',
        'tanpa_keterangan',
        'wali_kelas_nama',
        'wali_kelas_nip',
        'kota_rapor',
        'tanggal_rapor',
        'kepala_sekolah_nama',
        'kepala_sekolah_nip',
        'footer_right_text',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_rapor' => 'date',
        'items' => 'array',
        'sakit' => 'integer',
        'izin' => 'integer',
        'tanpa_keterangan' => 'integer',
    ];

    public const DEFAULT_CATATAN = 'Peserta didik sudah memiliki soft skill dan hard skill yang dibutuhkan di dalam dunia kerja';

    public const DEFAULT_FOOTER_RIGHT = 'Dicetak dari e-Rapor SMK v.7.0.6';

    /**
     * 4 Tujuan Pembelajaran & Deskripsi standar Rapor PKL SMK (Kurikulum Merdeka / e-Rapor SMK).
     */
    public static function defaultItems(?int $defaultScore = null): array
    {
        return [
            [
                'tujuan_pembelajaran' => 'Menerapkan soft skills yang dibutuhkan dalam dunia kerja (tempat PKL)',
                'skor' => $defaultScore,
                'deskripsi' => 'Peserta didik mampu menerapkan etika berkomunikasi secara lisan dan tulisan, integritas (antara lain jujur, disiplin, komitmen, dan tanggung jawab), etos kerja, bekerja secara mandiri dan/atau secara tim',
            ],
            [
                'tujuan_pembelajaran' => 'Menerapkan norma, POS dan K3LH yang ada pada dunia kerja (tempat PKL)',
                'skor' => $defaultScore,
                'deskripsi' => 'Peserta didik mampu menerapkan K3LH, kepedulian sosial dan lingkungan, serta ketaatan terhadap norma, POS yang berlaku di dunia kerja',
            ],
            [
                'tujuan_pembelajaran' => 'Menerapkan kompetensi teknis yang sudah dipelajari di sekolah dan/atau baru dipelajari pada dunia kerja (tempat PKL)',
                'skor' => $defaultScore,
                'deskripsi' => 'Peserta didik mampu menerapkan kompetensi teknis pada pekerjaan sesuai POS yang berlaku di dunia kerja',
            ],
            [
                'tujuan_pembelajaran' => 'Memahami alur bisnis dunia kerja tempat PKL dan wawasan wirausaha',
                'skor' => $defaultScore,
                'deskripsi' => 'Peserta didik mampu melakukan analisis usaha secara mandiri',
            ],
        ];
    }

    /**
     * Deteksi otomatis Program Keahlian & Konsentrasi Keahlian dari nama kelas SMK.
     *
     * @return array{program: string, konsentrasi: string}
     */
    public static function inferKeahlian(?string $namaKelas): array
    {
        $upper = strtoupper((string) $namaKelas);

        return match (true) {
            str_contains($upper, 'TKJ') || str_contains($upper, 'TJKT') => [
                'program' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'konsentrasi' => 'Teknik Komputer dan Jaringan',
            ],
            str_contains($upper, 'TJA') || str_contains($upper, 'TEL') => [
                'program' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'konsentrasi' => 'Teknik Jaringan Akses Telekomunikasi',
            ],
            str_contains($upper, 'RPL') || str_contains($upper, 'PPLG') => [
                'program' => 'Pengembangan Perangkat Lunak dan Gim',
                'konsentrasi' => 'Rekayasa Perangkat Lunak',
            ],
            str_contains($upper, 'ANI') => [
                'program' => 'Broadcasting dan Perfilman',
                'konsentrasi' => 'Animasi',
            ],
            str_contains($upper, 'DKV') || str_contains($upper, 'MM') => [
                'program' => 'Desain Komunikasi Visual',
                'konsentrasi' => 'Desain Komunikasi Visual',
            ],
            default => [
                'program' => 'Teknologi Informasi',
                'konsentrasi' => '-',
            ],
        };
    }

    public function siswa()
    {
        return $this->belongsTo(MasterSiswa::class, 'master_siswa_id');
    }

    public function penempatan()
    {
        return $this->belongsTo(PrakerinPenempatan::class, 'prakerin_penempatan_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getAverageScoreAttribute(): ?float
    {
        $scores = collect($this->items ?? [])
            ->pluck('skor')
            ->filter(fn ($v) => $v !== null && $v !== '' && is_numeric($v))
            ->map(fn ($v) => (float) $v);

        return $scores->isNotEmpty() ? round($scores->avg(), 1) : null;
    }

    public function getIsScoredAttribute(): bool
    {
        return $this->average_score !== null;
    }
}
