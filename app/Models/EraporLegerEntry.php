<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EraporLegerEntry extends Model
{
    protected $table = 'erapor_leger_entries';

    protected $fillable = [
        'erapor_leger_batch_id',
        'master_siswa_id',
        'row_number',
        'student_name',
        'nisn',
        'nis',
        'grades',
        'total_score',
        'average_score',
        'class_rank',
        'sick_days',
        'permitted_days',
        'absent_days',
        'extracurriculars',
    ];

    protected $casts = [
        'row_number' => 'integer',
        'grades' => 'array',
        'total_score' => 'float',
        'average_score' => 'float',
        'class_rank' => 'integer',
        'sick_days' => 'integer',
        'permitted_days' => 'integer',
        'absent_days' => 'integer',
        'extracurriculars' => 'array',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(EraporLegerBatch::class, 'erapor_leger_batch_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterSiswa::class, 'master_siswa_id');
    }
}
