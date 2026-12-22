<?php

namespace App;

/**
 * Cases are declared in the order they are walked through in the shop.
 */
enum ShoppingAisleEnum: string
{
    case PRODUCE = 'produce';
    case MEAT_AND_FISH = 'meat_and_fish';
    case FRESH = 'fresh';
    case BAKERY = 'bakery';
    case GROCERY = 'grocery';
    case CONDIMENTS = 'condiments';
    case DRINKS = 'drinks';
    case OTHER = 'other';
    case PANTRY = 'pantry';

    public function getLabel(): string
    {
        return trans('shopping_aisle.'.$this->value);
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::PRODUCE => 'tabler-apple',
            self::MEAT_AND_FISH => 'tabler-meat',
            self::FRESH => 'tabler-egg',
            self::BAKERY => 'tabler-bread',
            self::GROCERY => 'tabler-basket',
            self::CONDIMENTS => 'tabler-salt',
            self::DRINKS => 'tabler-bottle',
            self::OTHER => 'tabler-dots-circle-horizontal',
            self::PANTRY => 'tabler-home',
        };
    }
}
