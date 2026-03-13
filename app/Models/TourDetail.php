<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourDetail extends Model
{
    protected $table = "tourdetails";

    protected $fillable = ['tour_id', 'is_staty', 'target', 'date', 'created_at', 'updated_at','is_complete'];
}
