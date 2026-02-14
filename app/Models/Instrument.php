<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'instrument_questions')
            ->using(InstrumentQuestion::class)
            ->withPivot('question_order')
            ->withTimestamps();
    }
}
