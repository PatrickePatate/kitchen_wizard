<?php

namespace App\Http\Controllers;

use App\Models\RecipeDailySelection;

class ShoppingListController extends Controller
{
    public function index()
    {
        return view('shopping-list.index');
    }

    public function addTodaySelection()
    {
        $selection = RecipeDailySelection::forUser(auth()->user())?->preload();
        $selection?->addAllToShoppingListFor(auth()->user());

        return back();
    }

    public function clear()
    {
        auth()->user()->clearShoppingList();

        return back();
    }
}
