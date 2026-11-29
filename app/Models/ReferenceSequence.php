<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['prefix', 'year', 'last_number'])]
class ReferenceSequence extends Model
{
    use SoftDeletes;

    public $incrementing = false;

    protected $primaryKey = 'prefix';

    protected $keyType = 'string';

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'last_number' => 'integer',
        ];
    }
}
