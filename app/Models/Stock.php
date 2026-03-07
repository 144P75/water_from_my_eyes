<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Stock extends Model
{
    use HasFactory;

    protected $table = 'stocks';
    protected $fillable = [
        'product_id',
        'purchase_detail_id',
        'received_date', 
        'quantity_received',
        'quantity_remaining',
        'cost_per_pack',
        'exp_date'
    ];

    protected $casts = ['exp_date' => 'datetime',
    'received_date' => 'datetime' ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function purchaseDetail()
    {
        return $this->belongsTo(PurchaseDetail::class, 'purchase_detail_id');
    }
}
