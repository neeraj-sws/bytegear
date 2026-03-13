<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesTarget extends Model
{
    use HasFactory;

    protected $table = "sales_targets";

    protected $fillable = [
        'title',
        'start_date',
        'end_date',
        'sales_man_id',
        'total_amount',
        'status',
    ];

        // Define an accessor for the 'status' attribute
        public function getStatusLabelAttribute()
        {
            return $this->status == 1 ? 'Active' : 'Inactive';
        }

        public function categories()
        {
            return $this->hasMany(SalesTargetAdd::class);
        }

        public function salesTargetAdd()
        {
            return $this->hasMany(SalesTargetAdd::class);
        }

        public function salesPerson()
        {
            return $this->belongsTo(SalesPerson::class,'sales_man_id');
        }
        
}
