<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoneCity extends Model
{
    use HasFactory;
    protected $table = "zone_city";

    protected $fillable = ['zone_id', 'city_id','status'];

    public function zoneData()
    {
        return $this->belongsTo(Zone::class,'zone_id');
    }
    public function cityData()
    {
        return $this->belongsTo(City::class,'city_id');
    }
}
