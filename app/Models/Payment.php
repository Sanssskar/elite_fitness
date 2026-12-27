<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    protected $fillable = [
        'pricing_plan_id', 'plan_name', 'amount', 'currency', 'name', 'email', 'phone',
        'receipt_path', 'status', 'reject_reason', 'start_date', 'end_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::deleted(fn (self $payment) => Storage::disk('local')->delete($payment->receipt_path));
    }

    /** Payments that stop the same email from submitting again. */
    public function scopeBlocking(Builder $query, string $email): Builder
    {
        return $query->where('email', $email)->where(fn (Builder $q) => $q
            ->where('status', self::PENDING)
            ->orWhere(fn (Builder $q) => $q
                ->where('status', self::APPROVED)
                ->whereDate('end_date', '>=', today())));
    }
}
