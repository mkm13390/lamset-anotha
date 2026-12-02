<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBulkPreset extends Model
{
    protected $fillable = [
        'name',
        'action',
        'default_value',
        'warehouse_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'default_value' => 'decimal:3',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
