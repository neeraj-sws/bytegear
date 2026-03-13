<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $table = "orders";

    protected $fillable = [
        'reminder_time','is_reminder',
        'party_name','payment_term','city','dispached','code','distributor_id','distributor_other',
        'sales_person_id','distributor_third_party','user_id','number','amount','distributor_attachment',
        'status','is_api','is_new','is_primary','remark','is_dispatch','delivery_file','file_id',
        'is_cancel','is_assign','is_approve','is_hold','is_forsed_approve','is_cancel_by_distributer','party_id','order_webapi','delivered_webapi','reject_webapi','is_email','is_sms','delivere_id','delivery_remark','distributor_remark','	approv_by','invoice_number','is_web_api_cancel','is_web_api_approve','is_orderplaced_notify','is_hold_notify','is_reject_notify','is_dispatch_notify','is_assign_new_distributor','is_notify_for_assign_new_distributor','is_forsed_approve_notify','is_approve_notify'.'is_cancel_by_customer','checked_status'];

    public function city_name()
    {
        return $this->belongsTo(City::class,'city');
    }

    public function salesPerson()
    {
        return $this->belongsTo(SalesPerson::class,'user_id');
    }
    public function distributor()
    {
        return $this->belongsTo(Distributor::class,'sales_person_id');
    }
    public function order_item()
    {
        return $this->belongsTo(OrderItem::class,'code','order_code');
    }

    public function items(){
        return $this->hasMany(OrderItem::class,'order_code','code')->with('product');
    }
     public function user(){
        return $this->belongsTo(Customer::class,'party_id');
    }
    //  public function activity()
    // {
    //     return $this->hasMany(Activity::class, 'order_id','id');
    // }
     public function activity()
    {
        return $this->hasMany(Activity::class, 'order_id','id')->with('user:id,full_name');
    }
        public function file()
    {
        return $this->hasMany(UploadImage::class, 'id','delivery_file');
    }
}
