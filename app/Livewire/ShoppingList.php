<?php

namespace App\Livewire;

use App\Models\Miscs\ShoppingListCheckedItem;
use App\Models\Miscs\ShoppingListRecipe;
use App\Services\ShoppingAisleClassifier;
use App\Services\ShoppingListAggregator;
use App\ShoppingAisleEnum;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ShoppingList extends Component
{
    private const MAX_SERVINGS = 50;

    #[Validate('required|string|max:100')]
    public string $newItem = '';

    public function addItem(): void
    {
        $this->newItem = trim($this->newItem);
        $this->validate();

        auth()->user()->shoppingListCustomItems()->create(['label' => $this->newItem]);

        $this->reset('newItem');
    }

    public function toggleItem(string $key): void
    {
        $item = $this->ingredients($this->recipes())->get($key);

        if ($item === null) {
            return;
        }

        $checkedItems = auth()->user()->shoppingListCheckedItems();
        $existing = (clone $checkedItems)->where('item_key', $key)->first();

        if ($this->isValid($existing, $item) && $this->isStillEnough($existing->quantity_text, $item['quantity_text'])) {
            $existing->delete();

            return;
        }

        $checkedItems->updateOrCreate(['item_key' => $key], [
            'quantity_text' => $item['quantity_text'],
            'checked_at' => now(),
        ]);
    }

    public function toggleCustomItem(int $id): void
    {
        $item = auth()->user()->shoppingListCustomItems()->find($id);

        $item?->update(['checked_at' => $item->checked_at ? null : now()]);
    }

    public function removeCustomItem(int $id): void
    {
        auth()->user()->shoppingListCustomItems()->whereKey($id)->delete();
    }

    public function setServings(int $recipeId, int $servings): void
    {
        auth()->user()->shoppingListRecipes()
            ->where('recipe_id', $recipeId)
            ->update(['servings' => min(max($servings, 1), self::MAX_SERVINGS)]);
    }

    public function removeRecipe(int $recipeId): void
    {
        $entry = auth()->user()->shoppingListRecipes()->where('recipe_id', $recipeId)->first();

        if ($entry === null) {
            return;
        }

        $entry->delete();

        $this->dispatch('shopping-list-updated');
        $this->dispatch('toast',
            message: __('Recette retirée de la liste'),
            action: [
                'label' => __('Annuler'),
                'event' => 'shopping-list-restore-recipe',
                'params' => ['recipeId' => $recipeId, 'servings' => $entry->servings, 'addedAt' => $entry->added_at->timestamp],
            ],
        );
    }

    #[On('shopping-list-restore-recipe')]
    public function restoreRecipe(int $recipeId, ?int $servings = null, ?int $addedAt = null): void
    {
        auth()->user()->shoppingListRecipes()->firstOrCreate(['recipe_id' => $recipeId], [
            // The original date keeps what was already checked for this recipe
            'added_at' => $addedAt === null ? now() : Carbon::createFromTimestamp(min($addedAt, now()->timestamp), config('app.timezone')),
            'servings' => $servings === null ? null : min(max($servings, 1), self::MAX_SERVINGS),
        ]);

        $this->dispatch('shopping-list-updated');
    }

    public function clear(): void
    {
        auth()->user()->clearShoppingList();

        $this->dispatch('shopping-list-updated');
    }

    public function render()
    {
        $recipes = $this->recipes();
        $items = $this->items($recipes);
        [$picked, $remaining] = $items->partition('checked');

        // Salt, pepper and water are only a reminder: they never keep the list from being finished
        [$pantry, $toBuy] = $remaining->partition(fn (array $item) => $item['aisle'] === ShoppingAisleEnum::PANTRY);
        $total = $items->count() - $pantry->count();

        return view('livewire.shopping-list', [
            'recipes' => $recipes,
            'aisles' => collect(ShoppingAisleEnum::cases())
                ->map(fn (ShoppingAisleEnum $aisle) => [
                    'aisle' => $aisle,
                    'items' => $remaining->filter(fn (array $item) => $item['aisle'] === $aisle),
                ])
                ->filter(fn (array $group) => $group['items']->isNotEmpty()),
            'picked' => $picked,
            'total' => $total,
            'toBuyCount' => $toBuy->count(),
            'shareText' => $this->shareText($toBuy),
        ]);
    }

    /** @return Collection<int, ShoppingListRecipe> */
    private function recipes(): Collection
    {
        return auth()->user()->shoppingListRecipes()->with('recipe')->get()
            ->filter(fn (ShoppingListRecipe $entry) => $entry->recipe !== null);
    }

    private function ingredients(Collection $recipes): Collection
    {
        return app(ShoppingListAggregator::class)->aggregate($recipes);
    }

    private function items(Collection $recipes): Collection
    {
        $checkedItems = auth()->user()->shoppingListCheckedItems()->get()->keyBy('item_key');

        $ingredients = $this->ingredients($recipes)->map(function (array $item) use ($checkedItems) {
            $checkedItem = $checkedItems->get($item['key']);
            $wasChecked = $this->isValid($checkedItem, $item);
            $checked = $wasChecked && $this->isStillEnough($checkedItem->quantity_text, $item['quantity_text']);

            return [
                ...$item,
                'id' => null,
                'checked' => $checked,
                'already_picked' => $wasChecked && !$checked ? $checkedItem->quantity_text : null,
            ];
        });

        $customItems = auth()->user()->shoppingListCustomItems()->get()->map(fn ($item) => [
            'key' => 'custom-'.$item->id,
            'id' => $item->id,
            'label' => $item->label,
            'quantity_text' => '',
            'recipe_titles' => [],
            'aisle' => app(ShoppingAisleClassifier::class)->classify($item->label),
            'checked' => $item->checked_at !== null,
            'already_picked' => null,
        ]);

        return $ingredients->values()->concat($customItems);
    }

    /** A check made for past groceries does not count for a recipe added since. */
    private function isValid(?ShoppingListCheckedItem $checkedItem, array $item): bool
    {
        return $checkedItem !== null && $checkedItem->checked_at->gte($item['needed_since']);
    }

    /** Items checked before quantities were recorded (null) are trusted as they are. */
    private function isStillEnough(?string $pickedQuantity, string $neededQuantity): bool
    {
        return $pickedQuantity === null || $pickedQuantity === $neededQuantity;
    }

    private function shareText(Collection $toBuy): string
    {
        return collect(ShoppingAisleEnum::cases())
            ->map(function (ShoppingAisleEnum $aisle) use ($toBuy) {
                $lines = $toBuy
                    ->filter(fn (array $item) => $item['aisle'] === $aisle)
                    ->map(fn (array $item) => '- '.$item['label'].($item['quantity_text'] !== '' ? ' : '.$item['quantity_text'] : ''));

                return $lines->isEmpty() ? null : $aisle->getLabel()."\n".$lines->implode("\n");
            })
            ->filter()
            ->implode("\n\n");
    }
}
