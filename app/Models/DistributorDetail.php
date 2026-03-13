<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributorDetail extends Model
{
    protected $table = 'distributor_detials';

    protected $fillable = ['destributor_id','firm_name','pin_code','gst_num','dated','pan_number','select_organization','land','shop_address','delivery_address','associate_concern','business_description','maximum_business','fob_amount','credit_days','pdc_days','reason_creadit','profile_img','pan_img','bankstatement_img','companyregistration_img','gstregistration_img','passportsizephoto_img','adaarcard_img'];
    
}
