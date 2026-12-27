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

    public function getHoursAttribute(): ?string
    {
        if (! $this->opening_time || ! $this->closing_time) {
            return null;
        }

        return $this->opening_time->format('g:i A') . ' – ' . $this->closing_time->format('g:i A');
    }

    public function getHoursLineAttribute(): string
    {
        return implode(': ', array_filter([$this->days_label, $this->hours]));
    }

    public static function current(): self
    {
        return once(fn (): self => static::with(['phones', 'emails', 'socials'])->orderBy('id')->first()
            ?? static::create());
    }
}
