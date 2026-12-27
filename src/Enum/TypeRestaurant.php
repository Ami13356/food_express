<?php

namespace App\Enum;

enum TypeRestaurant: string
{
    case RESTAURANT = 'restaurant';
    case CUISINE_DE_QUARTIER = 'cuisine_de_quartier';
    case FAST_FOOD = 'fast_food';

    public function label(): string
    {
        return match ($this) {
            self::RESTAURANT => 'Restaurant',
            self::CUISINE_DE_QUARTIER => 'Cuisine de quartier',
            self::FAST_FOOD => 'Fast-food',
        };
    }
}
