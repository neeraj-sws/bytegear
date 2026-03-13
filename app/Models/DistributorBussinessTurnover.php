<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorBussinessTurnover extends Model
{
    protected $table = "distributor_bussiness_turnover";
    protected $fillable = ['distributor_id','bussiness_year','bussiness_turnover'];
}
