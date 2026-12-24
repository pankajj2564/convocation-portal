<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'roll_no',
        'name',
        'email',
        'phone',
        'degree',
        'branch',
        'passing_year',
        'overdue',
        'payment_status',
        'profile_completed',
        'is_registered',
    ];

    protected function casts(): array
    {
        return [
            'overdue' => 'decimal:2',
            'profile_completed' => 'boolean',
            'is_registered' => 'boolean',
        ];
    }

    // Student ka ek payment record ho sakta hai
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    // Helper: Convocation fee (1000) + overdue
    public function getTotalPayableAttribute(): float
    {
        $convocationFee = 1000;
        return round($convocationFee + (float) ($this->overdue ?? 0), 2);
    }
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid' || (bool) $this->is_registered;
    }
}