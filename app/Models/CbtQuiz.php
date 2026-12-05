<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtQuiz extends Model
{
    protected $fillable = [
        'cbt_category_id',
        'moodle_quiz_id',
        'moodle_course_id',
        'shortname',
        'fullname',
        'max_grade',
        'sumgrades',
        'timelimit',
        'timeopen',
        'question_count',
        'enrolled_count',
        'finished_count',
        'questions_json',
        'last_synced_at',
        'last_synced_by',
    ];

    protected function casts(): array
    {
        return [
            'moodle_quiz_id' => 'integer',
            'moodle_course_id' => 'integer',
            'max_grade' => 'float',
            'sumgrades' => 'float',
            'timelimit' => 'integer',
            'timeopen' => 'datetime',
            'question_count' => 'integer',
            'enrolled_count' => 'integer',
            'finished_count' => 'integer',
            'questions_json' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CbtCategory::class, 'cbt_category_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(CbtQuizResult::class);
    }

    public function lastSyncedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_synced_by');
    }
}
