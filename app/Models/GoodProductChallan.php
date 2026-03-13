<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class GoodProductChallan extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'quantity',
        'unknown_serial_qty',
        'good_product_id',
        'time',
        'model_num',
        'tax',
        'price',
        'hsn_number',
        'sub_total',
        'total',
       
    ]; 
   
    protected $with = ['serialNumber:good_product_challan_id,product_serial_id'];

    public function Product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function productAssignDetail()
    {
        return $this->belongsTo(GoodProduct::class,'good_product_id');
    }

    protected static function boot()
    {
        parent::boot();

        // Cascade delete serialNumbers when ProductStockChallan is deleted
        static::deleting(function ($productStockChallan) {
            $productStockChallan->serialNumber()->delete();
        });
    }

    public function serialNumber(){
        return $this->hasMany(GoodProductChallanSerial::class);
    }

}
