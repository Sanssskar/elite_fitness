<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;

/**
 * Small helpers shared by the public forms (contact + review).
 */
class SpamGuard
{
    /** Encrypted timestamp embedded in the form when the page is rendered. */
    public static function makeToken(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    /** Bots submit instantly (or replay an old token); humans take a few seconds. */
    public static function submittedTooFast(?string $token, int $minSeconds = 3, int $maxSeconds = 7200): bool
    {
        if (! $token) {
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

    /** Honeypot field filled in or time-trap tripped => treat as a bot. */
    public static function isBot(\Illuminate\Http\Request $request): bool
    {
        return $request->filled('website')
            || self::submittedTooFast($request->input('form_token'));
    }

    /** Trim, strip tags and collapse repeated whitespace. */
    public static function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = strip_tags($value);
        $value = preg_replace('/[ \t]+/u', ' ', $value);

        return trim($value);
    }

    /** Number of http(s):// or www. links in a string. */
    public static function countLinks(?string $text): int
    {
        return (int) preg_match_all('/https?:\/\/|www\./i', (string) $text);
    }
}
