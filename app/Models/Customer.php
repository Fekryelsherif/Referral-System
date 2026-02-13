<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Employee;
use App\Models\ReferralPath;
use App\Models\CustomerPoint;
use App\Models\PointLog;


class Customer extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'fname',
        'lname',
        'email',
        'phone',
        'referral_code',
        'employee_id',
    ];

    // Paths where this customer is ancestor
    public function referralDescendants()
    {
        return $this->hasMany(ReferralPath::class, 'ancestor_id');
    }

    // Paths where this customer is descendant
    public function referralAncestors()
    {
        return $this->hasMany(ReferralPath::class, 'descendant_id');
    }

    public function points()
    {
        return $this->hasOne(CustomerPoint::class);
    }

    public function pointLogs()
    {
        return $this->hasMany(PointLog::class);
    }
}