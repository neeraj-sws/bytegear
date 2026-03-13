<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampionParty extends Model
{
    use HasFactory;
    protected $table = "campion_parties";
    protected $fillable = [
        'party_name',
        'code',
        'mobile_no',
        'alternate_no',
        'campion_id',
        'total_amount',
    ];
    public function CampionName()
    {
        return $this->belongsTo(CampionTitle::class, 'campion_party_id');
    }
}
