<?php
declare(strict_types=1);

namespace App\Libs;

final class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        $token = Session::get(self::SESSION_KEY);

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::set(self::SESSION_KEY, $token);
        }

        return $token;
    }

    public static function verify(string $token): bool
    {
        $knownToken = Session::get(self::SESSION_KEY);

        return is_string($knownToken)
            && $knownToken !== ''
            && hash_equals($knownToken, $token);
    }

    public static function regenerate(): string
    {
        $token = bin2hex(random_bytes(32));
        Session::set(self::SESSION_KEY, $token);

        return $token;
    }
}
