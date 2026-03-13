<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $table = "attendances";
    protected $fillable = [
        'id',
        'seller_id',
        'status',
        'target_id',
        'login_time',
    ];

    public function target(){
        return $this->hasMany(Target::class,'id','target_id');
    }

    public function salse(){
        return $this->belongsTo(SalesPerson::class,'seller_id')->select('id', 'full_name');
    }
}
