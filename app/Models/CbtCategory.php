<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CbtCategory extends Model
{
    protected $fillable = [
        'moodle_category_id',
        'name',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'moodle_category_id' => 'integer',
            'last_synced_at' => 'datetime',
        ];
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(CbtQuiz::class);
    }
}
