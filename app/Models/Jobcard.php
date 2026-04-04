<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jobcard extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'from',
        'to',
        'reciever_type',
        'jobcard_unicode',
        'send_type',
        'recieve_type',
        'transfer_type',
        'is_accept',
        'product_type',
        'remark',
        'is_erp',
        'is_admin',
        'is_servicecenter',
        'servicecenter_id',
        'is_customer',
        'customer_id',
        'status',
        'comment',
        'is_dispatch',
        'dispatch_id',
        'pdf_id',
        'is_send',
        'is_done',
        'is_mail_send',
        'complaint_id',
        'decline_date',
        'transaction_date',
        'accept_date',
        'is_cancelled',
        'cancelled_date',
        'supplier_id',
        'is_supplier',
        'send_type',
        'ready_to_dispatch_due_date',
        'pre_acceptance_file_id',
    ];

    public function jobcardProduct()
    {
        return $this->hasMany(JobCardProduct::class, 'jobcard_id', 'id');
    }

    public function transactionDetail()
    {
        return $this->hasMany(TransactionDetail::class, 'jobcard_id', 'id');
    }

    public function jobcardPdf()
    {
        return $this->hasMany(JobCardPdf::class, 'id', 'pdf_id');
    }

    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'customer_id');
    }

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }

    public function preAcceptanceFile()
    {
        return $this->belongsTo(UploadImage::class, 'pre_acceptance_file_id');
    }
}
