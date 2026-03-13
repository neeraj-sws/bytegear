<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegionalZone extends Model
{
    use HasFactory;
    protected $table = "regional_zones";

    protected $fillable = [
        'zone_id',
        'state_id',
        'city_id',
        'distributor_id',
    ];

    public function states(){
        return $this->belongsTo(State::class,'state_id');
    }
    public function zone(){
        return $this->belongsTo(Zone::class,'zone_id');
    }
    public function city(){
        return $this->belongsTo(City::class,'city_id');
    }

    public function distributor(){
        return $this->belongsTo(Distributor::class,'distributor_id');
    }

}
