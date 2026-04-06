<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobcardSerialNumber extends Model
{
    use HasFactory;
    protected $table = "jobcard_serial_numbers";
    protected $fillable = [
        'product_id',
        'serial_number',
        'product_status',
        'jobcard_product_id',
        'is_admin',
        'is_erp',
        'is_servicecenter',
        'is_fresh',
        'is_damage',
        'servicecenter_id',
        'is_customer',
        'customer_id',
        'status',
        'in_progress',
        'is_unknown_serailnumber', // 0 = serial number, 1 = unknown serailnumber 
        'supplier_id',
        'is_supplier',
        'send_type',
        'is_rejected',
        'is_replaced',
        'replaced_id',
        'new_item',
        'is_garbage',
        'ready_to_dispatch',
        'code',
        'is_blocked_serial_number',
    ];

    public function jobcardProduct()
    {
        return $this->hasMany(JobcardProduct::class,'jobcard_product_id');
    }
    public function products()
    {
        return $this->hasMany(Product::class,'id');
    }
     public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
   
}
