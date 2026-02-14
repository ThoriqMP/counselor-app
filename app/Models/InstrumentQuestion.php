<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class InstrumentQuestion extends Pivot
{
    use HasUuids;

    protected $table = 'instrument_questions';

    public $incrementing = false;

    protected $keyType = 'string';
}
