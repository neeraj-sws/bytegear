<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permissions extends Model
{
    use HasFactory;

    protected $table = "permissions";

    protected $fillable = ['name','menu','guard_name'];

    public function subpermission()
    {
        return $this->hasMany(SubPermissions::class, 'menu_id');
    }

}
