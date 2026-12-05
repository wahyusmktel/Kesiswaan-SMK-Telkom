<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtSyncSetting extends Model
{
    public const DEFAULT_API_KEY = 'stella_cbt_sync_2026_9f4a8c1e7b3d5a20';

    protected $fillable = [
        'server_host',
        'api_key',
        'last_synced_at',
        'last_synced_by',
        'last_sync_summary',
    ];

    protected function casts(): array
    {
        return [
            'api_key' => 'encrypted',
            'last_synced_at' => 'datetime',
            'last_sync_summary' => 'array',
        ];
    }

    protected $hidden = ['api_key'];

    public function lastSyncedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_synced_by');
    }

    public static function current(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'server_host' => '11.217.55.50',
                'api_key' => self::DEFAULT_API_KEY,
            ]
        );
    }
}
