<?php

namespace App\Livewire\Actions;

use App\Models\Miscs\ShoppingListRecipe;
use App\Models\Recipe;
use Livewire\Component;

class AddToShoppingList extends Component
{
    public Recipe $recipe;

    public function mount(Recipe $recipe)
    {
        $this->recipe = $recipe;
    }

    public function add(?int $servings = null)
    {
        ShoppingListRecipe::firstOrCreate([
            'user_id' => auth()->id(),
            'recipe_id' => $this->recipe->id,
        ], [
            'added_at' => now(),
            'servings' => $servings === null ? null : min(max($servings, 1), 50),
        ]);

        $this->dispatch('shopping-list-updated');
        $this->dispatch('toast',
            message: __('Ajoutée à ta liste de courses'),
            type: 'success',
            action: ['label' => __('Voir'), 'url' => route('shopping-list')],
        );
    }

    public function remove()
    {
        $this->recipe->shoppingListRecipes()->where('user_id', auth()->id())->delete();

        $this->dispatch('shopping-list-updated');
        $this->dispatch('toast', message: __('Retirée de ta liste de courses'));
    }

    public function render()
    {
        return view('livewire.actions.add-to-shopping-list');
    }
}
