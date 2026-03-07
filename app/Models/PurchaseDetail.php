<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PurchaseOrder;

class PurchaseDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'po_id',
        'product_id',
        'pd_quantity',
        'pd_cost_per_pack',  
        'exp_date'
    ];

    protected $casts = [
        'exp_date' => 'datetime'
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function stock()
    {
        return $this->hasOne(Stock::class, 'purchase_detail_id');
    }
}