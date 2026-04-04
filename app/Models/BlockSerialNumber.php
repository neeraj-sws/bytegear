<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockSerialNumber extends Model
{
    protected $table = 'block_serial_numbers';

    protected $fillable = [
        'block_serial_number_product_id',
        'seral_number',
    ];

    public function blockSerialProduct(): BelongsTo
    {
        return $this->belongsTo(BlockSerialNumberProduct::class, 'block_serial_number_product_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
