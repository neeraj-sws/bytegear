<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampionTitle extends Model
{
    use HasFactory;
    protected $table = "campion_title";
    protected $fillable = [
        'id',
        'campion_party_id',
        'is_party',
        'cdc_pdc',
        'invoice_date',
        'invoice_no',
        'due_days',
        'amount',
        'alternate_no',
        'campion_id',
        'file',
        'is_image',
        'is_send',
        'created_at',
        'updated_at',
    ];
    public function CampionParty()
    {
        return $this->belongsTo(CampionParty::class, 'campion_party_id');
    }

    public function campions()
    {
        return $this->belongsTo(Campion::class, 'campion_id');
    }
}
