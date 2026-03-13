<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class ProductStock extends Model
{
    use HasFactory;
    protected $fillable = [
        'product',
        'serviceCenter',
        'quantity',
        'tranjectId',
        'status',
        'dateOfDispach',
        'billNoDispach',
        'currierName',
        'stoa_date',
        'vertical_mobile',
        'remark',
        'plant',
        'date',
        'file_id',
        'sub_total',
        'total',
    ]; 
    
    protected $with = ['ProductChallan'];
    
    public function ServiceCenter()
    {
        return $this->belongsTo(ServiceCenter::class,'serviceCenter');
    }
    


    protected static function boot()
    {
        parent::boot();

        // Cascade delete ProductStockChallans when ProductStock is deleted
        static::deleting(function ($productStock) {
            $productStock->ProductChallan()->delete();
        });
    }
    public function ProductChallan()
    {
        return $this->hasMany(ProductStockChallan::class,'product_stock_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function Image(){
        return $this->belongsTo(UploadImage::class,'file_id');
    }
}
