<?php

namespace App\Models\Miscs;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoppingListRecipe extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $guarded = [];

    protected $casts = [
        'servings' => 'integer',
        'added_at' => 'datetime',
    ];

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }

    public function effectiveServings(): ?int
    {
        return $this->servings ?? $this->recipe?->people;
    }

    public function servingsRatio(): float
    {
        $people = (int) $this->recipe?->people;

        return $people > 0 && $this->servings > 0 ? $this->servings / $people : 1;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
