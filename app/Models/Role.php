<?php

namespace App\Models;

use App\Enums\RoleScope;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Permission\Contracts\Role as RoleContract;
use Spatie\Permission\Exceptions\RoleAlreadyExists;
use Spatie\Permission\Guard;
use Spatie\Permission\Models\Role as SpatieRole;

use function Illuminate\Support\enum_value;

class Role extends SpatieRole
{
    use SoftDeletes;

    protected $fillable = [
        'key',
        'name',
        'guard_name',
        'scope',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'scope' => RoleScope::class,
        ];
    }

    public static function create(array $attributes = []): static
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
        $attributes['name'] = (string) enum_value($attributes['name']);
        $attributes['key'] ??= Str::snake($attributes['name']);

        $duplicate = static::query()
            ->where('guard_name', $attributes['guard_name'])
            ->where(function ($query) use ($attributes): void {
                $query->where('key', $attributes['key'])
                    ->orWhere('name', $attributes['name']);
            })
            ->exists();

        if ($duplicate) {
            throw RoleAlreadyExists::create($attributes['key'], $attributes['guard_name']);
        }

        /** @var static */
        return static::query()->create($attributes);
    }

    protected static function findByParam(array $params = []): ?RoleContract
    {
        if (isset($params['name'])) {
            $nameOrKey = $params['name'];
            $guardName = $params['guard_name'] ?? Guard::getDefaultName(static::class);

            return static::query()
                ->where('guard_name', $guardName)
                ->where(function ($query) use ($nameOrKey): void {
                    $query->where('key', $nameOrKey)
                        ->orWhere('name', $nameOrKey);
                })
                ->first();
        }

        return parent::findByParam($params);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(OrganizationInvitation::class);
    }
}
