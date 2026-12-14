<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EraporLegerBatch extends Model
{
    protected $table = 'erapor_leger_batches';

    protected $fillable = [
        'tahun_pelajaran_id',
        'rombel_id',
        'school_year',
        'semester',
        'class_name',
        'school_name',
        'subject_columns',
        'ekskul_columns',
        'original_filename',
        'total_rows',
        'matched_rows',
        'unmatched_rows',
        'uploaded_by',
    ];

    protected $casts = [
        'subject_columns' => 'array',
        'ekskul_columns' => 'array',
        'total_rows' => 'integer',
        'matched_rows' => 'integer',
        'unmatched_rows' => 'integer',
    ];

    public function entries(): HasMany
    {
        return $this->hasMany(EraporLegerEntry::class, 'erapor_leger_batch_id')->orderBy('row_number');
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }

    public function tahunPelajaran(): BelongsTo
    {
        return $this->belongsTo(TahunPelajaran::class, 'tahun_pelajaran_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function refreshCounts(): void
    {
        $total = $this->entries()->count();
        $matched = $this->entries()->whereNotNull('master_siswa_id')->count();

        $this->update([
            'total_rows' => $total,
            'matched_rows' => $matched,
            'unmatched_rows' => max(0, $total - $matched),
        ]);
    }
}
