<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefectiveProduct extends Model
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
    
    
    public function ServiceCenter()
    {
        return $this->belongsTo(User::class,'serviceCenter');
    }
    
    public function ProductChallan()
    {
        return $this->belongsTo(DefectiveProductChallan::class,'id','good_products_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
