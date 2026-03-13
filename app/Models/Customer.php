<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $table = "users";

    protected $fillable = [
        'otp','file_id','chaque_image','user_type','is_profile','is_verify','address','state','banifaciery_name','account_no','ifsc_code','token','gstNo',
        'full_name','email','phone','city','status','role','is_claim_user','zone_id','claim_user_type','is_complaint_user'];

    public function cityName()
    {
        return $this->belongsTo(City::class, 'city');
    }
    
     public function stateName()
    {
        return $this->belongsTo(State::class, 'state');
    }
    
     public function cityZone()
    {
        return $this->belongsTo(RegionalZone::class, 'city','city_id');
    }
     public function order(){
        return $this->hasMany(Order::class,'party_id','id');
    }
    
     public function shopImage()
    {
        return $this->belongsTo(UploadImage::class, 'file_id');
    }
     public function chaqueImage()
    {
        return $this->belongsTo(UploadImage::class, 'chaque_image');
    }
    
}
