<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EdmCategory extends Model
{
    use HasFactory;
    protected $table = "edm_categories";

    protected $fillable = ['title', 'status'];

    public function edm(){
        return $this->hasMany(Edm::class,'edm_category_id');
    }
}
