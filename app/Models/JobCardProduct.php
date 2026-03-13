<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class JobCardProduct extends Model
{
    use HasFactory;

    protected $table = "jobcard_products";
    protected $fillable = [
        'product_id',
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
        'added_by',
        'time',
        'jobcard_id',
        'price',
        'tax',
        'commission',
        'jobcard_serial_numbers',
         'is_id',
        'is_damage',
        'reciever_type',
    ]; 
    
    protected $with = ['ProductChallan'];
    
    // public function ServiceCenter()
    // {
    //     return $this->belongsTo(ServiceCenter::class,'serviceCenter');
    // }
    


    protected static function boot()
    {
        parent::boot();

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

    public function jobcardSerialNumber()
    {
        return $this->hasMany(JobcardSerialNumber::class,'jobcard_product_id');
    }

    public function jobcard()
    {
        return $this->belongsTo(Jobcard::class,'jobcard_id');
    }

    public function productData()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
