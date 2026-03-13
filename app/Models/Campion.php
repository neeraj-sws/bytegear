<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campion extends Model
{
    use HasFactory;
    protected $table = "campion";
    protected $fillable = [
        'id',
        'title',
        'file_name',
    ];
    public function CampionTitle()
    {
        return $this->hasMany(CampionTitle::class, 'campion_id');
    }
    public function CampionImportLog()
    {
        return $this->hasMany(ImportLog::class, 'campion_id');
    }
}
