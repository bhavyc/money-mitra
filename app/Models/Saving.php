<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SavingsContribution;
use App\Models\User;

class Saving extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'goal_name', 
        'target_amount', 
        'current_amount', 
        'target_month', 
        'status',
        // New fields from migration
        'category',
        'starting_amount',
        'contribution_frequency',
        'priority',
        'reminder_enabled',
        'reminder_day',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'starting_amount' => 'decimal:2',
        'reminder_enabled' => 'boolean',
        'reminder_day' => 'integer',
    ];

    public function contributions()
    {
        return $this->hasMany(SavingsContribution::class, 'goal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toArray()
    {
        $array = parent::toArray();
        
        // Ensure contributions are formatted if loaded
        if (isset($array['contributions']) && is_array($array['contributions'])) {
            $array['contributions'] = array_map(function($contribution) {
                if (is_array($contribution) && isset($contribution['date'])) {
                    return $contribution;
                }
                return $contribution;
            }, $array['contributions']);
        }
        
        return $array;
    }
}