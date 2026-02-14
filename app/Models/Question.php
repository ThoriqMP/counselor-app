<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'options' => 'array',
        'bobot' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    public function choices()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('option_order');
    }

    public function instruments()
    {
        return $this->belongsToMany(Instrument::class, 'instrument_questions')
            ->using(InstrumentQuestion::class)
            ->withPivot('question_order')
            ->withTimestamps();
    }
}
