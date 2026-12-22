<?php

namespace App\Models\Miscs;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ShoppingListCustomItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'checked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
