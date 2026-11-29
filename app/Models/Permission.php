<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Permission\Contracts\Permission as PermissionContract;
use Spatie\Permission\Exceptions\PermissionAlreadyExists;
use Spatie\Permission\Guard;
use Spatie\Permission\Models\Permission as SpatiePermission;

use function Illuminate\Support\enum_value;

class Permission extends SpatiePermission
{
    use SoftDeletes;

    protected $fillable = [
        'key',
        'name',
        'guard_name',
        'group',
        'description',
    ];

    public static function create(array $attributes = []): static
    {
        $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
        $attributes['name'] = (string) enum_value($attributes['name']);
        $attributes['key'] ??= Str::snake($attributes['name'], '.');

        $existing = static::getPermission([
            'name' => $attributes['key'],
            'guard_name' => $attributes['guard_name'],
        ]);

        if ($existing instanceof PermissionContract) {
            throw PermissionAlreadyExists::create($attributes['key'], $attributes['guard_name']);
        }

        /** @var static */
        return static::query()->create($attributes);
    }

    protected static function getPermission(array $params = []): ?PermissionContract
    {
        if (isset($params['name'])) {
            $nameOrKey = $params['name'];
            $guardName = $params['guard_name'] ?? Guard::getDefaultName(static::class);

            return static::getPermissions(['guard_name' => $guardName])
                ->first(static fn (self $permission): bool => $permission->key === $nameOrKey || $permission->name === $nameOrKey);
        }

        return parent::getPermission($params);
    }
}
