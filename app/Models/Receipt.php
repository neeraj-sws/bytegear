<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;
    protected $table = "receipt";

    // Add 'receipt_number' to the $fillable property to allow mass assignment
    protected $fillable = [
        'email',
        'status',
        'name',
    ];
}

