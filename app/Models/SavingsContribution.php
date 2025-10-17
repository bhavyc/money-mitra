<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingsContribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id', 'user_id', 'amount', 'date', 'note'
    ];

    // ✅ Cast as 'date' not 'datetime'
    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // ✅ Customize date serialization to ensure Y-m-d format
    protected $dateFormat = 'Y-m-d';

    public function goal()
    {
        return $this->belongsTo(Saving::class, 'goal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Override toArray to ensure consistent date format
    public function toArray()
    {
        $array = parent::toArray();
        
        if (isset($array['date']) && $this->date) {
            $array['date'] = $this->date->format('Y-m-d');
        }
        
        return $array;
    }
}