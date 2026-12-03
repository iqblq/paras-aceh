<?php

namespace App\Helpers;

class Generator
{
    /**
     * Token 4 karakter (huruf besar + angka, tanpa karakter yang membingungkan).
     * Contoh: A3K9
     */
    public static function token(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $token = '';
        for ($i = 0; $i < 4; $i++) {
            $token .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $token;
    }

    /**
     * Password 12 karakter: min 1 huruf besar, 1 kecil, 1 angka, 1 simbol.
     * Contoh: Kj7#mP2nX9qR
     */
    public static function password(): string
    {
        $upper   = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lower   = 'abcdefghjklmnpqrstuvwxyz';
        $digits  = '23456789';
        $symbols = '@$!%*?&#^()-_=+';

        $chars = [
            $upper[random_int(0, strlen($upper) - 1)],
            $upper[random_int(0, strlen($upper) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $lower[random_int(0, strlen($lower) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $digits[random_int(0, strlen($digits) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
            $symbols[random_int(0, strlen($symbols) - 1)],
        ];

        $all = $upper . $lower . $digits . $symbols;
        for ($i = 0; $i < 4; $i++) {
            $chars[] = $all[random_int(0, strlen($all) - 1)];
        }

        shuffle($chars);
        return implode('', $chars);
    }
}
