<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentTicket extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_score' => 'integer',
        'max_score' => 'integer',
        'access_token' => 'string',
        'summary_data' => 'array',
    ];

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
        return $this->hasMany(TicketAnswer::class, 'ticket_id');
    }

    public function counselingPoints()
    {
        return $this->hasMany(TicketCounselingPoint::class, 'ticket_id');
    }

    public function escalation()
    {
        return $this->hasOne(Escalation::class, 'ticket_id');
    }
}
