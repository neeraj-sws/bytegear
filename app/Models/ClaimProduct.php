<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimProduct extends Model
{
    use HasFactory;

    protected $table = "claim_products";

    protected $fillable = [
        'user_id',
        'product_code',
        'product_id',
        'price',
        'quantity'
    ];
}
