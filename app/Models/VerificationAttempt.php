<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'claim_id',
    'item_report_id',
    'user_id',
    'attempt_number',
    'action',
    'status',
    'checklist',
    'score',
    'verified_by',
    'remarks',
    'attempted_at',
])]
class VerificationAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'attempt_number' => 'integer',
            'checklist' => 'array',
            'score' => 'integer',
            'attempted_at' => 'datetime',
        ];
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }

    public function itemReport(): BelongsTo
    {
        return $this->belongsTo(ItemReport::class);
    }

    public function claimant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
