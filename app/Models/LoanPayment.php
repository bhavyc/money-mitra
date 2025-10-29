<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LoanPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'amount',
        'payment_date',
        'notes',
    ];

    // ✅ FIXED: Cast dates as 'date:Y-m-d' to ensure they're serialized without time
    protected $casts = [
        'payment_date' => 'date:Y-m-d',
        'amount' => 'decimal:2',
    ];

    /**
     * ✅ OVERRIDE: Custom serialization for dates to ensure YYYY-MM-DD format
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }

    /**
     * ✅ OPTIONAL: Custom accessor to ensure date is always returned as Y-m-d string
     */
    public function getPaymentDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}