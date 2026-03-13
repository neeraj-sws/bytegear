<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class JobCardPdf extends Model
{
    use HasFactory;
    protected $table = "jobcard_pdfs";
    protected $fillable = [
        'file',
    ];

    public function jobcardt()
    {
        return $this->hasMany(JobCard::class,'jobcard_id','id');
    }
    public function transactionDetail()
    {
        return $this->hasMany(TransactionDetail::class,'jobcard_id','id');
    }
    
  
}
