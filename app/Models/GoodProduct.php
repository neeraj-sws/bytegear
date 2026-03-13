<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class GoodProduct extends Model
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
    ]; 
    protected $with = ['ProductChallan'];
    
    public function ServiceCenter()
    {
        return $this->belongsTo(ServiceCenter::class,'serviceCenter');
    }
    

    public function BillFile()
    {
        return $this->belongsTo(UploadImage::class,'file_id');
    }
    
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($productStock) {
            $productStock->ProductChallan()->delete();
        });
    }
    public function ProductChallan()
    {
        return $this->hasMany(GoodProductChallan::class,'good_product_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
