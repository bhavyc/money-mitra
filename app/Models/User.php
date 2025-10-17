<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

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
        // 'personal_budget',
        // 'budget_left',
        // 'personal_carry_forward_balance',
        'firebase_uid',
        'dob',
        'budget',
        'gender',
        'occupation',
        'country',
        'city',
        'financial_goal',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'budget' => 'array',
            'dob' => 'date',
        ];
    }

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