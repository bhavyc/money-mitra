<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;

class User extends Authenticatable
{
  
  
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'lent_total',
        'owed_total',
        'phone_number',
        'firebase_uid',
        'dob',
        'budget',
        'gender',
        'occupation',
        'country',
        'city',
        'financial_goal',
        'personal_budget',
        'budget_left',
        'avatar_config',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * ✅ FIXED: The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'budget' => 'array',
            'dob' => 'date', // ✅ This will handle the conversion automatically
            'lent_total' => 'decimal:2',
            'owed_total' => 'decimal:2',
            'avatar_config' => 'array',
        ];
    }

    /**
     * ✅ OVERRIDE: Custom serialization for dates to ensure YYYY-MM-DD format
     */
    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d');
    }

    // ✅ REMOVED: getDobAttribute() - Let Laravel's casting handle it

    // ------------------- RELATIONS -------------------

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'groups_member', 'user_id', 'group_id')
                    ->withTimestamps();
    }

    public function splits()
    {
        return $this->hasMany(Split::class);
    }

    public function savings()
    {
        return $this->hasMany(\App\Models\Saving::class);
    }

    public function incomes()
    {
        return $this->hasMany(\App\Models\Income::class);
    }

    public function investments()
    {
        return $this->hasMany(\App\Models\Investment::class);
    }

    public function loans()
    {
        return $this->hasMany(\App\Models\Loan::class);
    }

    // ------------------- HELPERS -------------------

    public function updateTotals()
    {
        // Calculate lent total
        $this->lent_total = $this->splits()
            ->where('type', 'lent')
            ->sum('amount');

        // Calculate owed total
        $this->owed_total = $this->splits()
            ->where('type', 'owed')
            ->sum('amount');

        $this->save();
    }

     
}