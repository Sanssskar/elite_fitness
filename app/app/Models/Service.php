<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasVisibility;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'image',
        'features',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];
}
