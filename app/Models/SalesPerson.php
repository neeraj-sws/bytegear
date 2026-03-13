<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesPerson extends Model
{
    use HasFactory;

    protected $table = "distributor";

    protected $fillable = ['full_name','password','email','phone','status','role','category','is_admin','arrival_time','selected_admin','user_id','is_tour_enable','other_number'];

    public function regionalzones()
    {
        return $this->hasMany(RegionalZone::class,'distributor_id');
    }

    public function cat()
    {
        return $this->hasOne(Category::class,'id','category');
    }

    public function orders(){
        return $this->hasMany(Order::class,'user_id','id');
    }
}
