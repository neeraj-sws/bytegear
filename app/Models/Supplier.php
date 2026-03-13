<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supplier extends Model
{
    use HasFactory;
    protected $table = "suppliers";

    protected $fillable = ["name", "contact_person", "address", "status", "mobile_number", "gst_number", "city_id", "state_id", "pin_code", "email"];

    public function state():?BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city():?BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }


}
