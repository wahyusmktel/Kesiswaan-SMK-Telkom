<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtQuizResult extends Model
{
    protected $fillable = [
        'cbt_quiz_id',
        'moodle_user_id',
        'username',
        'nama_lengkap',
        'rombel',
        'ruang',
        'status',
        'started_at',
        'finished_at',
        'duration_minutes',
        'raw_score',
        'final_score',
        'answers_letters',
        'answers_scores',
    ];

    protected function casts(): array
    {
        return [
            'moodle_user_id' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'duration_minutes' => 'float',
            'raw_score' => 'float',
            'final_score' => 'float',
            'answers_letters' => 'array',
            'answers_scores' => 'array',
        ];
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(CbtQuiz::class, 'cbt_quiz_id');
    }
}
