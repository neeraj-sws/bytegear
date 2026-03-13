<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodProductChallanSerial extends Model
{
    use HasFactory;

    protected $appends = ['serial_number'];
    protected $fillable = ['good_product_challan_id','product_serial_id'];
    public function productStock(){
        return $this->BelongsTo(GoodProductChallan::class);
    }
    public function serial(){
        return $this->BelongsTo(ProductSerial::class,'product_serial_id');
    }

    public function GetSerialNumberAttribute(){
        return $this->serial()->first()->serial_no;
    }
}
