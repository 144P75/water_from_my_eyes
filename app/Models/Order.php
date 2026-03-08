<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'customer_id',
        'user_id',
        'o_date',
        'total_amount',
        'status'
    ];

    protected $casts = ['o_date' => 'datetime'];


    // relationship
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function orderdetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
