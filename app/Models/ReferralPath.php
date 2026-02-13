<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralPath extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ancestor_id',
        'descendant_id',
        'level',
    ];

    public function ancestor()
    {
        return $this->belongsTo(Customer::class, 'ancestor_id');
    }

    public function descendant()
    {
        return $this->belongsTo(Customer::class, 'descendant_id');
    }
}