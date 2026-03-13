<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationProfile extends Model
{
    use HasFactory;

    protected $table = "registration_profiles";


    protected $fillable = [
        'user_id',
        'unique_id',
        'requisitionNumber',
        'requestDate',
        'aspName',
        'proprietorName',
        'fatherHusbandName',
        'partnerName',
        'registrationAddress',
        'pinCode',
        'telephoneNo',
        'referBy',
        'gstNo',
        'compositeGSTIN',
        'gstCertificate',
        'icpEmailID',
        'asmEmailID',
        'panNo',
        'aadharNo',
        'landlordName',
        'landlordAddress',
        'companyType',
        'yearsSinceEstablishment',
        'bankName',
        'bankAcNo',
        'bankAccHolderName',
        'ifscCode',
        'status',
        'file',
        'gstImg',
        'adharImg',
        'landlordAdharImg',
        'agreementImage',
        'landlordContact',
        'contactNumber',
        'altContactNumber',
    ];  
    
    public function fileImage(){
        return $this->belongsTo(UploadImage::class,'file');
    }
    public function gstImage(){
        return $this->belongsTo(UploadImage::class,'gstImg');
    }
    public function adharImage(){
        return $this->belongsTo(UploadImage::class,'adharImg');
    }
    public function landlordAdharImage(){
        return $this->belongsTo(UploadImage::class,'landlordAdharImg');
    }
    public function agreementImag(){
        return $this->belongsTo(UploadImage::class,'agreementImage');
    }
    
}
