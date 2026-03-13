<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCenterProductStock extends Model
{
    use HasFactory;
    protected $table = "servicecenter_product_stocks";

    protected $fillable = ['product_id', 'total_quantity', 'purchased_quantity','remaining','fresh_product','damage_product','servicecenter_id'];

    
    public function productStock()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
 
}
