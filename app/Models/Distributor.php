<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    use HasFactory;
    protected $table = "distributor";

    protected $fillable = ['full_name','password','email','type','phone','status','role','category','is_admin','arrival_time','selected_admin','user_id','other_number','is_notify'];

    public function user(){
        return $this->hasOne(Customer::class,'distributor_id');
    }
    public function regionalZons(){
        return $this->hasMany(RegionalZone::class,'distributor_id');
    }
    public function distributorDetail(){
        return $this->hasOne(DistributorDetail::class,'destributor_id');
    }
    public function distributorBussinessTurnovers(){
        return $this->hasMany(DistributorBussinessTurnover::class,'distributor_id');
    }
    public function distributorBankDetail(){
        return $this->hasOne(DistributorBankDetail::class,'distributor_id');
    }
    public function distributorPartners(){
        return $this->hasMany(DistributorPartner::class,'distributor_id');
    }
    public function categoryes(){
        return $this->belongsTo(Category::class,'category');
    }
    public function claim(){
        return $this->hasOne(Claim::class,'distributor_id');
    }
    
    
    public function orders(){
        return $this->hasMany(Order::class,'sales_person_id','id');
    }
 
}
