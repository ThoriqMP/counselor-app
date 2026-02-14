<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychologistAvailability extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function psychologist()
    {
        return $this->belongsTo(User::class, 'psychologist_id');
    }
}
