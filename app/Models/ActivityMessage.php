<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityMessage extends Model
{
    use HasFactory;
    protected $table = "activity_type";
    protected $fillable = [
        'message_type',
    ];
}