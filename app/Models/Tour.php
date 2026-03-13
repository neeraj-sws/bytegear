<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tour extends Model
{
    use HasFactory;

    protected $table = "tour";

    protected $fillable = [
        'status',  
        'title', 
        'date',    
        'sales_id', 
    ];
    public function tourDetails()
    {
        return $this->hasMany(TourDetail::class);
    }
}
