<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LoanInstallment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'installment_number',
        'amount',
        'due_date',
        'status',
        'paid_date',
        'paid_amount',
        'notes',
    ];

    // ✅ FIXED: Cast dates as 'date:Y-m-d' to ensure they're serialized without time
    protected $casts = [
        'due_date' => 'date:Y-m-d',
        'paid_date' => 'date:Y-m-d',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'installment_number' => 'integer',
    ];

    /**
     * ✅ OVERRIDE: Custom serialization for dates to ensure YYYY-MM-DD format
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }

    /**
     * ✅ OPTIONAL: Custom accessors to ensure dates are always returned as Y-m-d strings
     */
    public function getDueDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function getPaidDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    /**
     * Relationship to loan
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * ✅ FIXED: Check if installment is overdue (compare dates only)
     */
    public function isOverdue(): bool
    {
        if ($this->status === 'paid') {
            return false;
        }
        
        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date)->startOfDay();
        
        return $today->isAfter($dueDate);
    }

    /**
     * ✅ FIXED: Get days overdue (accurate calculation)
     */
    public function getDaysOverdueAttribute(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date)->startOfDay();
        
        return $today->diffInDays($dueDate);
    }

    /**
     * Get remaining amount for this installment
     */
    public function getRemainingAmountAttribute(): float
    {
        if ($this->status === 'paid') {
            return 0.0;
        }
        return $this->amount - ($this->paid_amount ?? 0.0);
    }

    /**
     * Boot method to auto-update status
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-update status to overdue when checking
        static::retrieved(function ($installment) {
            if ($installment->status === 'pending' && $installment->isOverdue()) {
                $installment->status = 'overdue';
                $installment->saveQuietly();
            }
        });
    }

    /**
     * ✅ APPEND: Add computed attributes to JSON response
     */
    protected $appends = [
        'days_overdue',
        'remaining_amount',
    ];
}