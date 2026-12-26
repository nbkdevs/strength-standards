<?php

declare(strict_types=1);

namespace Nbkdevs\StrengthStandards;

/**
 * Bodyweight-relative powerlifting strength standards (Untrained to Elite).
 * Reference charts: https://dotscalculator.com/strength-standards
 */
final class StrengthStandards
{
    public const LB_TO_KG = 0.45359237;

    /**
     * Bodyweight multipliers [novice, intermediate, advanced, elite]
     */
    private const MULTIPLIERS = [
        'male' => [
            'squat'    => [1.25, 1.50, 2.00, 2.50],
            'bench'    => [1.00, 1.25, 1.50, 2.00],
            'deadlift' => [1.50, 2.00, 2.50, 3.00],
            'ohp'      => [0.65, 0.85, 1.10, 1.40],
            'total'    => [3.75, 4.75, 6.00, 7.50],
        ],
        'female' => [
            'squat'    => [0.95, 1.25, 1.60, 2.05],
            'bench'    => [0.65, 0.85, 1.15, 1.50],
            'deadlift' => [1.15, 1.50, 1.95, 2.45],
            'ohp'      => [0.45, 0.65, 0.85, 1.10],
            'total'    => [2.75, 3.60, 4.70, 6.00],
        ],
    ];

    /**
     * Return tier thresholds for a lifter's bodyweight, sex, and lift.
     *
     * @return array{novice: float, intermediate: float, advanced: float, elite: float}
     */
    public static function thresholds(float $bodyweight, string $sex, string $lift): array
    {
        $s = strtolower(trim($sex));
        $l = strtolower(trim($lift));
        if (!isset(self::MULTIPLIERS[$s][$l])) {
            throw new \InvalidArgumentException("Unsupported sex '{$sex}' or lift '{$lift}'.");
        }
        if ($bodyweight <= 0) {
            throw new \InvalidArgumentException('Bodyweight must be positive.');
        }
        [$nov, $int, $adv, $eli] = self::MULTIPLIERS[$s][$l];
        return [
            'novice'       => round($bodyweight * $nov, 1),
            'intermediate' => round($bodyweight * $int, 1),
            'advanced'     => round($bodyweight * $adv, 1),
            'elite'        => round($bodyweight * $eli, 1),
        ];
    }

    /**
     * Classify a lifted weight into Untrained, Novice, Intermediate, Advanced, or Elite.
     *
     * @return array{tier: string, ratio: float, next_tier: ?string, next_target: ?float}
     */
    public static function classify(float $bodyweight, float $lifted, string $sex, string $lift): array
    {
        $t = self::thresholds($bodyweight, $sex, $lift);
        $ratio = round($lifted / $bodyweight, 2);

        if ($lifted >= $t['elite']) {
            return ['tier' => 'Elite', 'ratio' => $ratio, 'next_tier' => null, 'next_target' => null];
        }
        if ($lifted >= $t['advanced']) {
            return ['tier' => 'Advanced', 'ratio' => $ratio, 'next_tier' => 'Elite', 'next_target' => $t['elite']];
        }
        if ($lifted >= $t['intermediate']) {
            return ['tier' => 'Intermediate', 'ratio' => $ratio, 'next_tier' => 'Advanced', 'next_target' => $t['advanced']];
        }
        if ($lifted >= $t['novice']) {
            return ['tier' => 'Novice', 'ratio' => $ratio, 'next_tier' => 'Intermediate', 'next_target' => $t['intermediate']];
        }
        return ['tier' => 'Untrained', 'ratio' => $ratio, 'next_tier' => 'Novice', 'next_target' => $t['novice']];
    }
}
