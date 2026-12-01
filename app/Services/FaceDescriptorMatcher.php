<?php

namespace App\Services;

class FaceDescriptorMatcher
{
    public const MATCH_THRESHOLD = 0.5;

    public static function distance(array $left, array $right): float
    {
        if (count($left) !== 128 || count($right) !== 128) {
            return INF;
        }

        $sum = 0.0;

        foreach ($left as $index => $value) {
            if (! is_numeric($right[$index] ?? null)) {
                return INF;
            }

            $sum += ((float) $value - (float) $right[$index]) ** 2;
        }

        return sqrt($sum);
    }
}
