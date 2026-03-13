<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class ImportLog extends Model
{
    use HasFactory, Notifiable;
    protected $table = "import_log";
    protected $guard  = 'web';

    protected $fillable = [

        'inWarranty',
        'jobSheetDate',
        'manualJobSheet',
        'serialNo',
        'modelAsPerInvoice',
        'condition',
        'invoiceNo',
        'invoiceDate',
        'stickerDate',
        'customerApproved',
        'warrantyRemark',
        'tableReplacement',
        'productCondition',
        'printRemark',
        'internalRemark',
        'searchCustomer',
        'enterSearchString',
        'customerType',
        'name',
        'mobile',
        'altltdno',
        'address',
        'email',
        'receiveType',
        'pinCode',
        'software',
        'adjustment',
        'engMobileNo',
        'remark',
        'finalOutcome',
        'reason',
        'selectEngineer',
        'product_file_id',
        'product_bill_file_id',
        'service_center_id',
        'complain_code',
        'defect_img',
        'defect_video',
        'product_id',
        'status',
        'defect_video_approvel',
        'defect_video_remark',
    ];


    public function CampionTitle()
    {
        return $this->belongsTo(CampionTitle::class, 'campion_title_id');
    }
    public function CampionName()
    {
        return $this->belongsTo(Campion::class, 'campion_id');
    }
}
