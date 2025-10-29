<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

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
        'interest_type',
        'compound_frequency',
        'interest_application',
        'late_fee_amount',
        'late_fee_type',
        'late_fee_paid',  // ✅ ADD THIS
        'has_installments',
        'installment_count',
        'installment_frequency',
        'settled_interest',
            'settled_late_fee',
            'settled_at',
    ];

    // ✅ FIXED: Cast dates as 'date:Y-m-d' to ensure they're serialized without time
    protected $casts = [
        'loan_date' => 'date:Y-m-d',
        'due_date' => 'date:Y-m-d',
        'principal_amount' => 'decimal:2',
        'remaining_balance' => 'decimal:2',
        'interest_rate' => 'decimal:2',
        'late_fee_amount' => 'decimal:2',
        'late_fee_paid' => 'decimal:2',  // ✅ ADD THIS
        'has_installments' => 'boolean',
        'installment_count' => 'integer',
         'settled_interest' => 'decimal:2',
    'settled_late_fee' => 'decimal:2',
    'settled_at' => 'datetime',
    ];

    /**
     * ✅ OVERRIDE: Custom serialization for dates to ensure YYYY-MM-DD format
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }

    /**
     * ✅ OPTIONAL: Custom accessor to ensure dates are always returned as Y-m-d strings
     */
    public function getLoanDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function getDueDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    /**
     * Relationship to user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to payments
     */
    public function payments()
    {
        return $this->hasMany(LoanPayment::class)->orderBy('payment_date', 'desc');
    }

    /**
     * Relationship to installments
     */
    public function installments()
    {
        return $this->hasMany(LoanInstallment::class)->orderBy('installment_number', 'asc');
    }

    /**
     * ✅ FIXED: Check if loan is overdue (compare dates only, no time)
     */
    public function isOverdue(): bool
    {
        if ($this->status !== 'active' || !$this->due_date) {
            return false;
        }
        
        // Compare dates at start of day (midnight)
        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date)->startOfDay();
        
        return $today->isAfter($dueDate) && $this->remaining_balance > 0;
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
    
    // ✅ SOLID: Use absolute value to ensure positive days
    return abs($today->diffInDays($dueDate));
}

    /**
     * ✅ NEW: Get days until due date
     */
    public function getDaysUntilDueAttribute(): ?int
    {
        if (!$this->due_date) {
            return null;
        }
        
        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date)->startOfDay();
        
        // If due date is today, return 0
        if ($today->isSameDay($dueDate)) {
            return 0;
        }
        
        // Return negative if overdue, positive if days remaining
        return $dueDate->diffInDays($today, false);
    }

    /**
     * Calculate late fee
     */
public function calculateLateFee(): float
{
    if (!$this->isOverdue() || $this->late_fee_amount <= 0) {
        return 0.0;
    }

    $totalLateFee = match($this->late_fee_type) {
        'fixed' => (float) $this->late_fee_amount,
        'percentage' => ($this->principal_amount * $this->late_fee_amount) / 100, // ✅ FIXED
        'daily' => $this->late_fee_amount * $this->days_overdue,
        default => (float) $this->late_fee_amount,
    };
    
    // ✅ Subtract what's already been paid
    $unpaidLateFee = $totalLateFee - $this->late_fee_paid;
    
    return ceil(max(0, $unpaidLateFee));
}

    /**
 * Get total interest for this loan
 */
public function getTotalInterestAttribute(): float
{
    // ✅ If settled, return the stored snapshot value
    if ($this->status === 'completed' && $this->settled_interest !== null) {
        return ceil($this->settled_interest);
    }

    // ✅ Otherwise calculate dynamically for active loans
    if ($this->interest_rate <= 0) {
        return 0.0;
    }

    // Calculate duration correctly
    $loanDate = Carbon::parse($this->loan_date)->startOfDay();
    
    if ($this->due_date) {
        // If due date is set, use it as end date
        $endDate = Carbon::parse($this->due_date)->startOfDay();
    } else {
        // If no due date, use today or completion date
        $endDate = $this->status === 'completed' && $this->updated_at
            ? Carbon::parse($this->updated_at)->startOfDay()
            : Carbon::today();
    }
    
    // Use absolute value to ensure positive duration
    $days = abs($loanDate->diffInDays($endDate));
    
    $years = $days / 365.0;
    $rate = $this->interest_rate / 100;
    $baseAmount = $this->principal_amount;

    // Calculate based on interest type
    if ($this->interest_type === 'compound') {
        $n = match($this->compound_frequency) {
            'monthly' => 12,
            'quarterly' => 4,
            'yearly' => 1,
            default => 12,
        };
        
        $amount = $baseAmount * pow((1 + $rate / $n), $n * $years);
        $interest = $amount - $baseAmount;
    } else {
        // Simple interest: P × R × T
        $interest = $baseAmount * $rate * $years;
    }
    
    // Round UP (ceiling) - matches Flutter's ceilToDouble()
    return ceil($interest);
}

/**
 * Get TOTAL late fees ever accumulated for this loan
 */
public function getTotalLateFeeAttribute(): float
{
    // ✅ If settled, return the stored snapshot value
    if ($this->status === 'completed' && $this->settled_late_fee !== null) {
        return ceil($this->settled_late_fee);
    }

    // ✅ Otherwise calculate dynamically for active loans
    if (!$this->due_date || $this->late_fee_amount <= 0) {
        return 0.0;
    }

    $today = Carbon::today();
    $dueDate = Carbon::parse($this->due_date)->startOfDay();
    $daysLate = $today->diffInDays($dueDate, false); // negative if overdue
    
    // Not overdue yet (future or today)
    if ($daysLate >= 0) {
        return 0.0;
    }
    
    // Calculate total accumulated late fee
    $totalLateFee = match($this->late_fee_type) {
        'fixed' => (float) $this->late_fee_amount,
        'percentage' => ($this->principal_amount * $this->late_fee_amount) / 100,
        'daily' => $this->late_fee_amount * abs($daysLate),
        default => (float) $this->late_fee_amount,
    };
    
    return ceil($totalLateFee);
}



    /**
     * Get total amount due (including late fees)
     */
    public function getTotalAmountDueAttribute(): float
{
    return $this->remaining_balance + $this->total_interest + $this->calculateLateFee();
}

    /**
     * ✅ APPEND: Add computed attributes to JSON response
     */
    protected $appends = [
    'days_overdue',
    'days_until_due',
    'total_interest',
    'total_amount_due',
    'total_late_fee',  // ✅ ADD THIS
];
}