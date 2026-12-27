<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiteSetting extends Model
{
    protected $fillable = [
        'address',
        'days_label',
        'opening_time',
        'closing_time',
        'closed_note',
        'payment_qr',
    ];

    protected $casts = [
        'opening_time' => 'datetime:H:i',
        'closing_time' => 'datetime:H:i',
    ];

    public function phones(): HasMany
    {
        return $this->hasMany(SiteSettingPhone::class)->orderBy('sort_order');
    }

    public function emails(): HasMany
    {
        return $this->hasMany(SiteSettingEmail::class)->orderBy('sort_order');
    }

    public function socials(): HasMany
    {
        return $this->hasMany(SiteSettingSocial::class)->orderBy('sort_order');
    }

    /**
     * There is only ever one settings row — fetch it (creating it if needed)
     * with its related phones, emails, and socials already loaded.
     */
    public static function current(): self
    {
        return static::with(['phones', 'emails', 'socials'])->firstOrCreate(['id' => 1]);
    }
}
