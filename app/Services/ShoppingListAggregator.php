<?php

namespace App\Services;

use App\Models\Miscs\ShoppingListRecipe;
use App\ShoppingAisleEnum;
use App\Support\IngredientQuantity;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ShoppingListAggregator
{
    public function __construct(private readonly ShoppingAisleClassifier $classifier)
    {
    }

    /**
     * Merges the ingredients of every recipe of the list, scaled to the servings asked for each of them.
     *
     * @param Collection<int, ShoppingListRecipe> $entries with their recipe loaded
     * @return Collection<string, array{key: string, label: string, quantity_text: string, recipe_titles: array<int, string>, aisle: ShoppingAisleEnum, needed_since: Carbon}>
     */
    public function aggregate(Collection $entries): Collection
    {
        $groups = [];

        foreach ($entries as $entry) {
            foreach ((array) $entry->recipe?->ingredients as $ingredient) {
                $label = trim((string) ($ingredient['label'] ?? ''));

                if ($label === '') {
                    continue;
                }

                // "oeufs" and "oeuf" are the same thing to buy
                $key = mb_substr(mb_strtolower(trim((string) ($ingredient['singular'] ?? '')) ?: $label), 0, 255);

                $groups[$key] ??= ['label' => $label, 'quantities' => [], 'raw_texts' => [], 'recipe_titles' => [], 'needed_since' => $entry->added_at];
                $groups[$key]['needed_since'] = $groups[$key]['needed_since']->min($entry->added_at);
                $groups[$key]['recipe_titles'][$entry->recipe->title] = true;

                $quantity = str_replace(',', '.', (string) ($ingredient['quantity'] ?? ''));
                $quantityText = trim((string) ($ingredient['quantity_text'] ?? ''));

                if (is_numeric($quantity) && $quantity > 0) {
                    [$amount, $unit] = IngredientQuantity::normalize(
                        (float) $quantity * $entry->servingsRatio(),
                        $ingredient['quantity_unit'] ?? $this->unitFromText($quantityText),
                    );
                    $groups[$key]['quantities'][$unit] = ($groups[$key]['quantities'][$unit] ?? 0) + $amount;
                } elseif ($quantityText !== '') {
                    $groups[$key]['raw_texts'][$quantityText] = true;
                }
            }
        }

        return collect($groups)
            ->map(fn (array $group, string|int $key) => [
                'key' => (string) $key,
                'label' => $group['label'],
                'quantity_text' => collect($group['quantities'])
                    ->map(fn (float $amount, string $unit) => IngredientQuantity::format($amount, $unit))
                    ->merge(array_keys($group['raw_texts']))
                    ->implode(' + '),
                'recipe_titles' => array_keys($group['recipe_titles']),
                'aisle' => $this->classifier->classify($group['label']),
                'needed_since' => $group['needed_since'],
            ])
            ->sortBy(fn (array $item) => Str::lower(Str::ascii($item['label'])));
    }

    /** Recipes added by hand or extracted from a URL may have no "quantity_unit": "100 g" => "g" */
    private function unitFromText(string $quantityText): string
    {
        return trim((string) preg_replace('/^[\d.,\/\s]+/', '', $quantityText));
    }
}
