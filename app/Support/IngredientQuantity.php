<?php

namespace App\Support;

/**
 * Normalizes the units found in recipes so quantities can be added up, and formats the result for a shopping list.
 */
class IngredientQuantity
{
    /** unit => [base unit, factor] */
    private const CONVERSIONS = [
        'mg' => ['g', 0.001],
        'g' => ['g', 1],
        'gr' => ['g', 1],
        'gramme' => ['g', 1],
        'kg' => ['g', 1000],
        'ml' => ['ml', 1],
        'cl' => ['ml', 10],
        'dl' => ['ml', 100],
        'l' => ['ml', 1000],
        'litre' => ['ml', 1000],
    ];

    private const INVARIABLE = ['noix', 'gros', 'jus', 'à', 'de', 'demi'];

    /** @return array{0: float, 1: string} quantity and base unit */
    public static function normalize(float $quantity, string $unit): array
    {
        $unit = self::singular(mb_strtolower(trim($unit)));
        [$base, $factor] = self::CONVERSIONS[$unit] ?? [$unit, 1];

        return [$quantity * $factor, $base];
    }

    public static function format(float $quantity, string $unit): string
    {
        return match ($unit) {
            'g' => $quantity >= 1000 ? self::number($quantity / 1000).' kg' : self::number($quantity, 0).' g',
            'ml' => match (true) {
                $quantity >= 1000 => self::number($quantity / 1000).' l',
                $quantity >= 10 => self::number($quantity / 10, 1).' cl',
                default => self::number($quantity, 0).' ml',
            },
            // Half an onion is still an onion to buy
            '' => self::number(ceil(round($quantity, 2)), 0),
            // Spoons, slices, jars… rounded up to the next half: nobody buys 1.17 spoons
            default => self::number(ceil(round($quantity * 2, 2)) / 2).' '.($quantity > 1.5 ? self::plural($unit) : $unit),
        };
    }

    private static function number(float $number, int $decimals = 2): string
    {
        // Never round a small amount down to "0 g"
        $rounded = round($number, $decimals) ?: round($number, 2);

        return str_replace('.', app()->getLocale() === 'fr' ? ',' : '.', (string) $rounded);
    }

    private static function singular(string $unit): string
    {
        return self::mapWords($unit, fn (string $word) => match (true) {
            str_ends_with($word, 'eaux') => mb_substr($word, 0, -1),
            mb_strlen($word) > 2 => rtrim($word, 's'),
            default => $word,
        });
    }

    private static function plural(string $unit): string
    {
        // "cuillère à soupe" => "cuillères à soupe": only what comes before the preposition agrees
        [$head, $tail] = array_pad(preg_split('/(?= (?:à|de|d\') ?)/u', $unit, 2), 2, '');

        return self::mapWords($head, fn (string $word) => match (true) {
            preg_match('/[sxz]$/', $word) === 1 => $word,
            str_ends_with($word, 'eau') => $word.'x',
            default => $word.'s',
        }).$tail;
    }

    private static function mapWords(string $text, callable $callback): string
    {
        return implode(' ', array_map(
            fn (string $word) => in_array($word, self::INVARIABLE, true) ? $word : $callback($word),
            explode(' ', $text),
        ));
    }
}
