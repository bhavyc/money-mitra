<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // UPDATED fillable fields to match our new columns
    protected $fillable = [
        'user_id',
        'loan_type',
        'party_name',
        'principal_amount',
        'remaining_balance',
        'interest_rate',
        'loan_date',
        'due_date',
        'status',
        'notes',
    ];

    // ADDED casts for better data handling
    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'principal_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ADDED relationship to payments
    public function payments()
    {
        return $this->hasMany(LoanPayment::class)->orderBy('payment_date', 'desc');
    }
}