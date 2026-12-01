<?php

namespace App\Support;

class Sapaan
{
    /** Waktu sapaan menurut jam WIB: pagi, siang, sore, atau malam. */
    public static function waktu(): string
    {
        $jam = now('Asia/Jakarta')->hour;

        return match (true) {
            $jam < 4 => 'malam',
            $jam < 11 => 'pagi',
            $jam < 15 => 'siang',
            $jam < 18 => 'sore',
            default => 'malam',
        };
    }
}
