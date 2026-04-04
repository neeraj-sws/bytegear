<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlockSerialNumberProduct extends Model
{
    protected $table = 'block_serial_number_products';

    protected $fillable = [
        'product_id',
        'added_by_id',
        'added_by_guard',
        'source',
        'reason',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function serialNumbers(): HasMany
    {
        return $this->hasMany(BlockSerialNumber::class, 'block_serial_number_product_id');
    }
}
