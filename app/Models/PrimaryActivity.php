<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryActivity extends Model
{
    use HasFactory;
    protected $table = "primary_order_activity";
    protected $fillable = [
        'order_id',
        'user_id',
        'message_type',
        'distributor_id',
        'is_partial',
        'message'
    ];
    public function msg()
    {
        return $this->belongsTo(ActivityMessage::class, 'message');
    }
      public function user(){
        return $this->belongsTo(Distributor::class,'distributor_id');
    }
}
