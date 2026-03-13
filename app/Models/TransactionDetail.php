<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $table = "transaction_details";
    protected $fillable = ['tranjectId','dateOfDispach','billNoDispach','currierName','walkinname','walkintranjectId','file_id','jobcard_id','status','docketnumber','dispachnumber','walkinname','receiveType'];
    
    
     public function dispatchImg(){
        return $this->belongsTo(UploadImage::class,'file_id');
    }
}
