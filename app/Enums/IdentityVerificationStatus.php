<?php

namespace App\Enums;

enum IdentityVerificationStatus: string
{
    case Unverified = 'unverified';
    case Pending = 'pending';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Unverified => 'Unverified',
            self::Pending => 'Pending Review',
            self::Verified => 'ID Verified',
            self::Rejected => 'Rejected',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Unverified => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            self::Pending => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::Verified => 'bg-success-subtle text-success border border-success-subtle',
            self::Rejected => 'bg-danger-subtle text-danger border border-danger-subtle',
        };
    }
}
