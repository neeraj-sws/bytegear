<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryOrderItem extends Model
{
    use HasFactory;

    protected $table = "distributor_order_item";

    protected $fillable = [
        'order_id',
        'item_name',
        'quantity',
        'price',
        'total_price',
        'order_code'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'item_name', 'id');
    }
}
