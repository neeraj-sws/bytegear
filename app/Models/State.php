<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;
    protected $table = "all_states";

    protected $fillable = ['state_title', 'is_home', 'status'];
    public function zone()
    {
        return $this->hasMany(Zone::class, 'state');
    }
}
