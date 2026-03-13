<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ComplaintSerialNumber extends Model
{
    use HasFactory, Notifiable;
    protected $table = 'complaint_serial_number';

    protected $fillable = [
        'complaint_id',
        'serial_number',
        'unknown_serial_number',
        'seral_type',
        'unique_code',
    ];  
    
  
    
}
