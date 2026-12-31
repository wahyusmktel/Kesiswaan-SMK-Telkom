<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FingerprintDevice extends Model
{
    public const ACCESSIBLE_ROLES = [
        'KAUR SDM',
        'Operator',
    ];

    protected $fillable = [
        'name',
        'ip_address',
        'port',
        'serial_number',
        'location',
        'is_active',
        'allowed_roles',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'port' => 'integer',
        'allowed_roles' => 'array',
    ];

    public static function userIsSuperAdmin(?User $user, ?string $activeRole = null): bool
    {
        if (! $user) {
            return false;
        }

        if ($activeRole !== null && $activeRole !== '') {
            return $activeRole === 'Super Admin' && $user->hasRole('Super Admin');
        }

        return $user->hasRole('Super Admin');
    }

    public function scopeAccessibleTo(Builder $query, ?User $user, ?string $activeRole = null): Builder
    {
        if (static::userIsSuperAdmin($user, $activeRole)) {
            return $query;
        }

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        $roles = ($activeRole !== null && $activeRole !== '')
            ? [$activeRole]
            : $user->getRoleNames()->all();

        if (empty($roles)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(function (Builder $sub) use ($roles) {
            foreach ($roles as $role) {
                $sub->orWhereJsonContains('allowed_roles', $role);
            }
        });
    }

    public function isAccessibleBy(?User $user, ?string $activeRole = null): bool
    {
        if (static::userIsSuperAdmin($user, $activeRole)) {
            return true;
        }

        if (! $user) {
            return false;
        }

        $allowed = $this->allowed_roles ?? [];
        if (empty($allowed)) {
            return false;
        }

        $roles = ($activeRole !== null && $activeRole !== '')
            ? [$activeRole]
            : $user->getRoleNames()->all();

        return ! empty(array_intersect($roles, $allowed));
    }

    public function fingerprintUsers(): HasMany
    {
        return $this->hasMany(FingerprintUser::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(FingerprintAttendance::class);
    }
}
