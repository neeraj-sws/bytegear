<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubPermissions extends Model
{
    use HasFactory;

    protected $table = "sub_permissions";

    protected $fillable = ['name','menu_id','guard_name'];

    public function Subpermission()
    {
        return $this->belongsTo(Permissions::class, 'menu_id');
    }

}
