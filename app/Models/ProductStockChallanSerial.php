<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStockChallanSerial extends Model
{
    use HasFactory;

    // protected $with = ['serial'];
    protected $appends = ['serial_number'];
    protected $fillable = ['product_stock_challan_id','product_serial_id'];
    public function productStock(){
        return $this->BelongsTo(ProductStockChallan::class);
    }
    public function serial(){
        return $this->BelongsTo(ProductSerial::class,'product_serial_id');
    }

    public function GetSerialNumberAttribute(){
        return $this->serial()->first()->serial_no;
    }
}
