<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends Model
{
    use HasFactory;
    protected $table = "roles";

    protected $fillable = ['name', 'status','role_permissions'];

    public function admins()
    {
        return $this->hasMany(Admin::class, 'role', 'id');
    }
}
