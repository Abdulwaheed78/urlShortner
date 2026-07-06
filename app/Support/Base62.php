<?php

namespace App\Support;

final class Base62
{
    private const ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    public static function encode(int $number, int $padLength = 0): string
    {
        $alphabet = self::ALPHABET;
        $base = strlen($alphabet);
        $encoded = '';

        do {
            $encoded = $alphabet[$number % $base].$encoded;
            $number = intdiv($number, $base);
        } while ($number > 0);

        return $padLength > 0 ? str_pad($encoded, $padLength, '0', STR_PAD_LEFT) : $encoded;
    }
}
