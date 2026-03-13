<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryOrder extends Model
{
    use HasFactory;

    protected $table = "distrbutor_orders";

    protected $fillable = [
         'party_name',
        'credit_days',
        'code',
        'amount',
        'date',
        'status',
        'po_number',
        'file_id',
        'remark',
        'is_partial'
        ];

    // public function distributor()
    // {
    //     return $this->belongsTo(Distributor::class,'party_name');
    // }
     public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'party_name')->with('distributorDetail');
    }

    public function items()
    {
        return $this->hasMany(PrimaryOrderItem::class, 'order_code','code')->with('product');
    }
    //  public function activity()
    // {
    //     return $this->hasMany(Activity::class, 'order_id','id');
    // }
        public function activity()
    {
        return $this->hasMany(PrimaryActivity::class, 'order_id','id')->with('user:id,full_name');
    }
}
