<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;

class SpamGuard
{
    public static function makeToken(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    public static function submittedTooFast(mixed $token, int $minSeconds = 3, int $maxSeconds = 7200): bool
    {
        if (! is_string($token) || $token === '') {
            return true;
        }

        try {
            $startedAt = (int) Crypt::decryptString($token);
        } catch (\Throwable) {
            return true;
        }

        $elapsed = now()->timestamp - $startedAt;

        return $elapsed < $minSeconds || $elapsed > $maxSeconds;
    }

    public static function isBot(\Illuminate\Http\Request $request): bool
    {
        return $request->filled('website')
            || self::submittedTooFast($request->input('form_token'));
    }

    public static function clean(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = strip_tags($value);
        $value = preg_replace('/[ \t]+/u', ' ', $value);

        return trim($value);
    }

    public static function countLinks(?string $text): int
    {
        return (int) preg_match_all('/https?:\/\/|www\./i', (string) $text);
    }
}
