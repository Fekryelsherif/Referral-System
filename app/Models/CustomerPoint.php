<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPoint extends Model
{
    protected $fillable = [
        'customer_id',
        'total_points',
    ];

    protected $casts = [
        'total_points' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}