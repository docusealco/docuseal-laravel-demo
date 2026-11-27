<?php

namespace App\Support;

class Base58
{
    const ALPHABET = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';

    public static function generate(int $length = 14): string
    {
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= self::ALPHABET[random_int(0, 57)];
        }

        return $result;
    }
}
