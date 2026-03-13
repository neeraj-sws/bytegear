<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ProductSerial extends Model
{
    use HasFactory;
    protected $fillable = [
        'category',
        'product_name',
        'main_product_id',
        'distibuter', 
        'date_of_invoice',
        'serial_no',
        'expire_month',
        'status',
        'product_type',
        'user_id',
        'user_type',
    ];   
    
    public function Category()
    {
        return $this->belongsTo(Category::class,'category');
    }
    
    public function Product()
    {
        return $this->belongsTo(Product::class, 'main_product_id');
    }

    

}
