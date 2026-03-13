<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'type_id',
        'is_erp',
        'is_admin',
        'is_servicecenter',
        'notification_from',
        'notification_to',
        'action',
        'servicecenter_id',
        'erp_id',
        'admin_id',
        'message',
        'meta_id',
        'receiver',
        'transfer_type',
    ];

    public function NotificationMessages()
    {
        return $this->belongsTo(NotificationMeta::class, 'meta_id');
    }
    public function jobcard()
    {
        return $this->belongsTo(Jobcard::class, 'type_id');
    }

    public function servicecenter()
    {
        return $this->belongsTo(ServiceCenter::class, 'servicecenter_id');
    }
   
}
