<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','investment_name','amount','investment_date','current_value','type','notes'
    ];

    // --- ADD THIS CASTS ARRAY ---
    protected $casts = [
        'investment_date' => 'date',
        'amount' => 'decimal:2',
        'current_value' => 'decimal:2',
    ];
    // --- END OF ADDED CODE ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

