<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = "add_products";

    protected $fillable = ['product_name', 'price','status','model_num','product_category_id','master_cartoon','tex','hsn_number','commission','stock','unknown_serial_stock','defective_stock','unknown_serial_number'];

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class,'product_category_id');
    }

    public function serialNumber(){
        return $this->hasMany(ProductSerial::class,'main_product_id');
    }

    public function getCountOfSerialNumbers()
    {
        return $this->serialNumber()
                    ->where(['user_id'=> 0,'user_type'=> 0,'status'=> 1])
                    ->count();
    }

    public function scProduct(){
        return $this->hasOne(SCProduct::class,'product_id');
    }
    
      public function jobcardProductSn(){
        return $this->hasMany(JobcardSerialNumber::class,'product_id');
    }

    public function jobcardProductId()
    {
        return $this->hasMany(JobCardProduct::class,'product_id');
    }

    public function jobcardProductSerialNumber()
    {
        return $this->hasMany(JobcardSerialNumber::class,'product_id');
    }
    public function jobcardProduct()
    {
        return $this->hasMany(JobCard::class,'product_id');
    }
    
    public function jobcardProductStocks(){
        return $this->belongsTo(ErpProductStock::class,'id','product_id');
    }
    
    public function adminJobcardProductStocks(){
        return $this->belongsTo(AdminProductStock::class,'id','product_id');
    }

    public function ServiceJobcardProductStocks(){
        return $this->belongsTo(ServiceCenterProductStock::class,'id','product_id');
    }
}
