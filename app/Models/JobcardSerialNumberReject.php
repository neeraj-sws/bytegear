<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobcardSerialNumberReject extends Model
{
    use HasFactory;
    protected $table = "jobcard_serial_number_rejects";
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
        'is_supplier',
        'supplier_id'
    ];

    public function jobcardProduct()
    {
        return $this->hasMany(JobcardProduct::class,'jobcard_product_id');
    }
   
}
