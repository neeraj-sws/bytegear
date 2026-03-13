<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorPartner extends Model
{
    protected $table = "distributor_partner";
    protected $fillable = ['distributor_id','name','designation','residence_address','residence_phone','mobile','pan_no','adhar_no','email'];
}
