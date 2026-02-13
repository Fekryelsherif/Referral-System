<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointLog extends Model
{
    protected $fillable = [
        'customer_id',
        'source_customer_id',
        'level',
        'points',
    ];

    protected $casts = [
        'level' => 'integer',
        'points' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sourceCustomer()
    {
        return $this->belongsTo(Customer::class, 'source_customer_id');
    }
}