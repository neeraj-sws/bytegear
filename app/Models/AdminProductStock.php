<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminProductStock extends Model
{
    use HasFactory;
    protected $table = "admin_product_stocks";

    protected $fillable = ['product_id', 'total_quantity', 'purchased_quantity','remaining','fresh_product','damage_product'];
 

    public function productStock()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
