<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Complaint extends Model
{
    use HasFactory, Notifiable;


    protected $fillable = [
      
        'inWarranty',
        'jobSheetDate',
        'productCategory',
        'modelNumber',
        'hsmNumber',
        'manualJobSheet',
        'serialNo',
        'courierName',
        'docketNumber',
        'service_center_id',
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
        'complain_code',
        'defect_img',
        'defect_video',
        'product_id',
        'status',
        'defect_video_approvel',
        'defect_video_remark',
        'RwrRemark',
        'dispatch_status',
        'tranjectId',
        'dateOfDispach',
        'billNoDispach',
        'currierName',
        'dispatch_img',
        'jobcard_id',
        'walkinname',
        'walkinnumber',
        'RwrwalkinName',
        'RwrNumber',
        'delivery_receiveType',
        'RwrcourierName',
        'RwrdocketNumber',
        'service_complaint_code',
        'code',
        'invoice_file_id',
        'otp',
        'credit_note_file',
        'ready_to_dispatch',
    ];  
    
    public function serviceCenter()
    {
        return $this->belongsTo(ServiceCenter::class, 'service_center_id');
    }
    public function Customer()
    {
        return $this->belongsTo(Customer::class, 'searchCustomer');
    }
    public function ProductDetails()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function dispatchImg(){
        return $this->belongsTo(UploadImage::class,'dispatch_img');
    }
    
    public function complaintSerialNumbers(){
        return $this->hasMany(ComplaintSerialNumber::class,'complaint_id');
    }
    
    public function invoiceFile(){
        return $this->belongsTo(UploadImage::class,'invoice_file_id');
    }
    
    public function docFile(){
        return $this->belongsTo(UploadImage::class,'credit_note_file');
    }
    
}
