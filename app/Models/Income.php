<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'source', 'amount', 'income_date', 'notes', 'loan_id'];

    // ✅ ADD THIS: Cast amount to double/float
    protected $casts = [
        'amount' => 'double',
        'income_date' => 'date',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}