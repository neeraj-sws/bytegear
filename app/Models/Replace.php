<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Replace extends Model
{
    use HasFactory, Notifiable;

    protected $guard  = 'web';

    protected $table   = 'replace_product';

    protected $fillable = [
      
        'jobsheet_no',
        'material_code',
        'issue_store',
        'replacement_qty',
        'isn',
        'material_in_out',
        'replacement_date',
        'org_serial_number',
        'repl_serial_no',
        'recieve_store',
        'material_condition',
        'isunknown_serial_num',
        'complaint_number',
   
    ];   
    
    public function file()
    {
        return $this->belongsTo(UploadImage::class, 'file_id');
    }
    public function User()
    {
        return $this->belongsTo(User::class, 'service_center_id');
    }
    public function Product()
    {
        return $this->belongsTo(Product::class, 'productCondition');
    }

    public function ProductImg()
    {
        return $this->belongsTo(UploadImage::class, 'product_file_id');
    }

    public function ProductBillImg()
    {
        return $this->belongsTo(UploadImage::class, 'product_bill_file_id');
    }
}
