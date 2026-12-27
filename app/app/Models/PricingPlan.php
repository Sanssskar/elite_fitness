<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasVisibility;

    protected $fillable = [
        'name',
        'price',
        'currency',
        'period',
        'features',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];
}
