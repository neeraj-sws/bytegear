<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpProductStock extends Model
{
    use HasFactory;
    protected $table = "erp_product_stocks";

    protected $fillable = ['product_id', 'total_quantity', 'purchased_quantity','remaining','fresh_product','damage_product'];
 
}
