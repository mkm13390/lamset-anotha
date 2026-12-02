<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBulkRun extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'action',
        'value',
        'warehouse_id',
        'variant_count',
        'reference',
        'snapshot_json',
        'undone_at',
    ];

    protected $casts = [
        'value' => 'decimal:3',
        'variant_count' => 'integer',
        'undone_at' => 'datetime',
    ];
}
