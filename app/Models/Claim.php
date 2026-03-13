<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    use HasFactory;

    protected $table = "claim";

    protected $fillable = [
         'purchase_date',
        'invoice_no',         // Add new column
        'product_id',         // Add new column
        'freight_amount',     // Add new column
        'claim_details',      // Add new column
        'generated_by',       // Add new column
        'distributor_id',     // Add new column
        'invoice_image',      // Add new column
        'total_amount',       // Add new column
        'transport_receipt',  // Add new column
        'search_id',          // Add new column
        'code',
        'is_schemes_user',
        'remark',
        ];

    public function distributor()
    {
        return $this->belongsTo(Distributor::class,'distributor_id');
    }

    public function user()
    {
        return $this->belongsTo(Customer::class,'generated_by');
    }

    public function scheme()
    {
        return $this->belongsTo(Scheme::class,'schemes_id'); 
    }
        public function items()
    {
        return $this->hasMany(ClaimProduct::class, 'product_code', 'code');
    }

    public function transportimg()
    {
        return $this->belongsTo(UploadImage::class,'transport_receipt');
    }
    public function invoiceimg()
    {
        return $this->belongsTo(UploadImage::class, 'invoice_image');
    }
}
