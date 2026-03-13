<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourCity extends Model
{
    protected $table = "tour_city";
    protected $fillable = ['tourdetails_id', 'city_id', 'created_at', 'updated_at'];
}
