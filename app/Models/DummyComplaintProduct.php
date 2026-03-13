<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DummyComplaintProduct extends Model
{
    use HasFactory;
    protected $table = "dummy_complaint_products";
    protected $fillable = [
        'product_id',
        'serial_number',
        'code',
        'unknown_serial_number',
        'modelNumber',
        'hsmNumber',
        'seral_type',
    ];

     public function Product()
    {
        return $this->belongsTo(Product::class);
    }
   
}
