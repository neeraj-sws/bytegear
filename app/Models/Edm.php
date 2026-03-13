<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Edm extends Model
{
    use HasFactory;
    protected $table = "edms";

    protected $fillable = ['edm_category_id', 'file_id'];

    public function edmcat()
    {
        return $this->hasOne(EdmCategory::class, 'id', 'edm_category_id');
    }

    public function uploadImage()
    {
        return $this->belongsTo(UploadImage::class, 'file_id', 'id');
    }
}
