<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;
    protected $table = "targets";
    protected $fillable = [
        'id',
        'saler_id',
        'city_id',
        'zone_id',
        'target',
        'target_date',
    ];

    public function zone(){
        return $this->belongsTo(Zone::class,'zone_id');
    }

public function city(){
        return $this->belongsTo(City::class,'city_id');
    }


    public function salse(){
        return $this->belongsTo(SalesPerson::class,'saler_id')->select('id', 'full_name');
    }
}
