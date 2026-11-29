<?php

namespace App\Models;

use App\Enums\MembershipStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'organization_id', 'role_id', 'status', 'invited_by', 'approved_by', 'approved_at'])]
class OrganizationMembership extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => MembershipStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        $syncRoles = static function (self $membership): void {
            $membership->syncUserSpatieRoles();
        };

        static::saved($syncRoles);
        static::deleted($syncRoles);
    }

    public function syncUserSpatieRoles(): void
    {
        $user = $this->user()->first();
        if (! $user instanceof User) {
            return;
        }

        $activeRoleIds = self::query()
            ->where('user_id', $user->id)
            ->where('status', MembershipStatus::Active)
            ->pluck('role_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $allMembershipRoleIds = self::query()
            ->where('user_id', $user->id)
            ->pluck('role_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $currentRoleIds = $user->roles()->pluck('id')->all();
        $customRoleIds = array_values(array_diff($currentRoleIds, $allMembershipRoleIds));

        if ($this->role_id !== null && $this->status !== MembershipStatus::Active) {
            $customRoleIds = array_values(array_diff($customRoleIds, [$this->role_id]));
        }

        $targetRoleIds = array_values(array_unique(array_merge($activeRoleIds, $customRoleIds)));
        $targetRoles = Role::query()->whereIn('id', $targetRoleIds)->get();

        $user->syncRoles($targetRoles);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
