<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralPointRule extends Model
{
    protected $fillable = [
        'level',
        'points',
    ];

    protected $casts = [
        'level' => 'integer',
        'points' => 'integer',
    ];

    
}
