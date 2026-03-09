<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'customer_id',
        'user_id',
        'amount',
        'receive',
        'change',
        'method',
        'payment_date'
    ];

    // relationship
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}