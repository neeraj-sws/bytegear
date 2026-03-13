<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefectiveProductChallan extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'good_products_id',
        'time',
        'model_num',
        'tax',
        'price',
        'hsn_number',
        'sub_total',
        'total',
        'unknown_serial_qty',
    ]; 

    protected $with = ['serialNumber']; 

    public function Product() 
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productAssignDetail()
    {
        return $this->belongsTo(DefectiveProduct::class, 'good_products_id');
    }

    protected static function boot()
    {
        parent::boot();

        // Cascade delete serialNumbers when ProductStockChallan is deleted
        static::deleting(function ($productStockChallan) {
            $productStockChallan->serialNumber()->delete();
        });
    }

    public function serialNumber()
    {
        return $this->hasMany(DefectiveProductChallanSerial::class,);
    }
}
