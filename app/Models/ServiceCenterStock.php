<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCenterStock extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'service_senter_stocks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'service_senter_id',
        'stock',
        'without_serial_stock',
        'product_stock_id',
        'status',
        'store_status',
        'complaint_id',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Get the product associated with the stock.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class,'service_senter_id','id');
    }
    public function productStock()
    {
        return $this->belongsTo(ProductStock::class,'product_stock_id');
    }
}
