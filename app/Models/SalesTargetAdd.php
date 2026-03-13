<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesTargetAdd extends Model
{
    use HasFactory;

    protected $table = "sales_targets_categories";

    protected $fillable = [
        'category_id',
        'amount',
        'sales_target_id',
    ];

    // Define an accessor for the 'status' attribute
    public function getStatusLabelAttribute()
    {
        return $this->status == 1 ? 'Active' : 'Inactive';
    }

    public function salesTarget()
    {
        return $this->belongsTo(SalesTarget::class);
    }
}
