<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;
    protected $table = "order_activity";
    protected $fillable = [
        'order_id',
        'user_id',
        'message_type',
        'distributor_id',
        'is_partial'
    ];
    public function msg(){
        return $this->belongsTo(ActivityMessage::class,'message_type');
    }
    public function user(){
        return $this->belongsTo(Distributor::class,'user_id');
    }
     public function party(){
        return $this->belongsTo(Customer::class,'user_id');
    }
}
// <?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class Activity extends Model
// {
//     use HasFactory;
//     protected $table = "activity_log";
//     protected $fillable = [
//         'edit_id',
//         'status',
//         'is_partial',
//         'is_update',
//         'date',
//         'order_id'
//     ];
// }
