<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorBankDetail extends Model
{
    protected $table = "distributor_bankdetails";
    protected $fillable = ['distributor_id','bank_name','branch_name','city_name','bank_account_num','ifsc_code'];
}
