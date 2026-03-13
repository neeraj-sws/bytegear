<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = "order_item";

    protected $fillable = [
        'order_id',
        'item_name',
        'quantity',
        'price',
        'total_price',
        'status',
        'order_code'];
    
    public function product()
    {
        return $this->belongsTo(Product::class,'item_name','id')->select('id','product_name','price');
    }
    
}
