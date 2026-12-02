<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBadge extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'icon',
        'background_color',
        'text_color',
        'shape',
        'position',
        'type',
        'threshold',
        'priority',
        'show_on_card',
        'show_on_product',
        'is_active',
    ];

    protected $casts = [
        'threshold' => 'integer',
        'priority' => 'integer',
        'show_on_card' => 'boolean',
        'show_on_product' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(
            ProductBadgeAssignment::class
        );
    }
}
