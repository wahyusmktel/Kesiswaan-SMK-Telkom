<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PilketosBilik extends Model
{
    use HasFactory;

    protected $table = 'pilketos_biliks';

    protected $fillable = [
        'nama_bilik',
        'urutan',
        'kode_registrasi',
        'device_token',
        'is_registered',
        'is_active',
        'registered_at',
        'last_seen_at',
        'registered_ip',
        'user_agent',
        'created_by',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_registered' => 'boolean',
        'is_active' => 'boolean',
        'registered_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function generateUniqueCode(): string
    {
        do {
            $code = 'BLK-' . strtoupper(Str::random(5));
        } while (self::where('kode_registrasi', $code)->exists());

        return $code;
    }

    public static function nextUrutan(): int
    {
        return ((int) self::max('urutan')) + 1;
    }
}
