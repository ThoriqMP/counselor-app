<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollRecord extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'assessment_fee' => 'decimal:2',
        'escalation_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => 'pending',
    ];

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }
}
