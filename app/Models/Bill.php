<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'patient_id',
        'appointment_id',
        'consultation_fee',
        'medicine_fee',
        'other_charges',
        'tax',
        'total_amount',
        'status',
        'payment_method',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'medicine_fee' => 'decimal:2',
            'other_charges' => 'decimal:2',
            'tax' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'due_date' => 'date',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
