<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentRegistration extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'registration_date' => 'date',
        'completion_date' => 'date',
        'total_score' => 'integer',
        'max_score' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'registration_id');
    }

    public function counselingPoints()
    {
        return $this->hasMany(CounselingPoint::class, 'registration_id');
    }
}
