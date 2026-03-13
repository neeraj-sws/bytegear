<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampionCronLog extends Model
{
    use HasFactory;
    protected $table = "campion_cron_log";
    protected $fillable = [
        'type',
        'id',
    ];

}
