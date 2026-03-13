<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ServiceCenter extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = "service_centers";
    
    protected $fillable = ['password','show_password', 'phone','is_login','email','name','request_type','vertical','date','city','state','status','mgApplicable','security','amsEmailId','request_by','category','request_type','vertical','GSTNo','demo_file','plant_code','login_on'];

    public function State()
    {
        return $this->belongsTo(State::class,'state','id');
    }
    public function City()
    {
        return $this->belongsTo(City::class,'city');
    }

    public function demoImage(){
        return $this->belongsTo(UploadImage::class,'demo_file');
    }

    public function CsProfile()
    {
        return $this->hasOne(RegistrationProfile::class,'user_id');
    }
    public function ServiceJobcardProductStocks(){
        return $this->belongsTo(ServiceCenterProductStock::class,'id','servicecenter_id');
    }
}
