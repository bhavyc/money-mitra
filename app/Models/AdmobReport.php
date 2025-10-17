<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmobReport extends Model
{
     protected $fillable = [
        'user_id',
        'impressions',
        'clicks',
        'estimated_earnings',
        'report_date',
    ];
}
