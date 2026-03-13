<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    use HasFactory;
    protected $table = "schemes";

    protected $fillable = ['heading', 'status', 'note', 'cat_type', 'cat_value'];

    public function Items(){
        return $this->hasMany(SchemeItems::class,'schemes_id');
    }
}
