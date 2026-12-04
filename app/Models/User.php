<?php

namespace App\Models;

use App\Enums\IdentityVerificationStatus;
use App\Enums\MembershipStatus;
use App\Enums\RoleScope;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'google_id',
    'name',
    'email',
    'avatar_url',
    'locale',
    'status',
    'identity_verification_status',
    'identity_id_type',
    'identity_id_number_last4',
    'identity_document_path',
    'identity_submitted_at',
    'identity_verified_by',
    'identity_verified_at',
    'identity_rejection_reason',
    'last_login_at',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory;
    use HasRoles {
        hasPermissionTo as protected spatieHasPermissionTo;
        hasRole as protected spatieHasRole;
    }
    use Notifiable;
    use SoftDeletes;

    protected string $guard_name = 'web';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'status' => UserStatus::class,
            'identity_verification_status' => IdentityVerificationStatus::class,
            'identity_submitted_at' => 'datetime',
            'identity_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class);
    }

    public function activeMemberships(): HasMany
    {
        return $this->hasMany(OrganizationMembership::class)
            ->where('status', MembershipStatus::Active);
    }

    public function activeInstitutionalMembership(): ?OrganizationMembership
    {
        return $this->activeMemberships()
            ->with(['role.permissions', 'organization'])
            ->whereHas('role', function ($query): void {
                $query->whereIn('scope', [RoleScope::Platform->value, RoleScope::Organization->value]);
            })
            ->orderByRaw('CASE WHEN organization_id IS NULL THEN 0 ELSE 1 END')
            ->first();
    }

    public function isPlatformSuperAdmin(): bool
    {
        if ($this->status !== UserStatus::Active) {
            return false;
        }

        if ($this->hasRole('platform_super_admin')) {
            return true;
        }

        return $this->activeMemberships()
            ->whereNull('organization_id')
            ->whereHas('role', fn ($query) => $query->where('key', 'platform_super_admin'))
            ->exists();
    }

    public function isInstitutionalUser(): bool
    {
        if ($this->status !== UserStatus::Active) {
            return false;
        }

        if ($this->activeInstitutionalMembership() !== null) {
            return true;
        }

        return $this->roles()
            ->whereIn('scope', [RoleScope::Platform->value, RoleScope::Organization->value])
            ->exists();
    }

    public function organizationId(): ?int
    {
        return $this->activeInstitutionalMembership()?->organization_id;
    }

    public function roleKey(): string
    {
        $membershipKey = $this->activeInstitutionalMembership()?->role?->key;
        if ($membershipKey !== null) {
            return $membershipKey;
        }

        return $this->roles()->first()?->key ?? 'public_user';
    }

    public function belongsToOrganization(int $organizationId): bool
    {
        return $this->activeMemberships()
            ->where('organization_id', $organizationId)
            ->exists();
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        if ($this->spatieHasRole($roles, $guard)) {
            return true;
        }

        if (is_string($roles)) {
            $this->loadMissing('roles');
            $candidates = str_contains($roles, '|') ? $this->convertPipeToArray($roles) : [$roles];

            return ($guard ? $this->roles->where('guard_name', $guard) : $this->roles)
                ->contains(fn (Role $role): bool => in_array($role->key, $candidates, true));
        }

        return false;
    }

    public function hasPermissionTo($permission, ?string $guardName = null): bool
    {
        if ($this->status !== UserStatus::Active) {
            return false;
        }

        if ($this->spatieHasPermissionTo($permission, $guardName)) {
            return true;
        }

        if (! $this->isInstitutionalUser() && $this->roles()->doesntExist()) {
            $publicRole = Role::query()->where('key', 'public_user')->first();
            if ($publicRole instanceof Role) {
                $permissionModel = $this->filterPermission($permission, $guardName);

                return $publicRole->hasPermissionTo($permissionModel, $guardName);
            }
        }

        return false;
    }

    public function hasPermission(string $permissionKey): bool
    {
        if ($this->status !== UserStatus::Active) {
            return false;
        }

        return $this->checkPermissionTo($permissionKey);
    }

    public function reportedItems(): HasMany
    {
        return $this->hasMany(ItemReport::class, 'reporter_user_id');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class, 'claimant_user_id');
    }

    public function notificationDeliveries(): HasMany
    {
        return $this->hasMany(NotificationDelivery::class);
    }

    public function hasVerifiedIdentity(): bool
    {
        return $this->identity_verification_status === IdentityVerificationStatus::Verified;
    }

    public function identityVerifier(): BelongsTo
    {
        return $this->belongsTo(self::class, 'identity_verified_by');
    }

    public function verificationAttempts(): HasMany
    {
        return $this->hasMany(VerificationAttempt::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
