<?php

namespace App\Models;

use App\Models\Concerns\HasVisibility;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasVisibility;

    public const CATEGORIES = [
        'Zumba' => 'Zumba',
        'Yoga' => 'Yoga',
        'Studio' => 'Studio',
        'Event' => 'Event',
    ];

    protected $fillable = [
        'title',
        'image',
        'alt_text',
        'category',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
