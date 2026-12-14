<?php

namespace App\Support;

/** Grāmatu vāku un muguriņu krāsas, lai viena grāmata visur izskatās vienādi. */
class Krasas
{
    /** @var array<int, array{0: string, 1: string}> [fons, teksts] */
    public const PALETE = [
        ['#1f4fb3', '#fff'], ['#d39a2c', '#2a1606'], ['#2b2a33', '#fff'], ['#8c3b5a', '#fff'],
        ['#2f6466', '#fff'], ['#c4552d', '#fff'], ['#3d3f8f', '#fff'], ['#ece0cc', '#3b0d14'],
    ];

    /** @return array{0: string, 1: string} */
    public static function gramatai(int $gramatasId): array
    {
        return self::PALETE[$gramatasId % count(self::PALETE)];
    }
}
