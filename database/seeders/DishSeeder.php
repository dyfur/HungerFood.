<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    public function run(): void
    {
        $pasta = Category::where('name', 'Pasta')->first()?->id;
        $pizza = Category::where('name', 'Pizza')->first()?->id;
        $dranken = Category::where('name', 'Dranken')->first()?->id;

        $samples = [
            [
                'category_id' => $pasta,
                'name' => 'Pasta Creamy Vulcano',
                'description' => 'Roomsaus, kipfilet, ui, paprika en spaanse peper',
                'price' => 17.25,
                'is_available' => true,
            ],
            [
                'category_id' => $pasta,
                'name' => 'Spaghetti Carbonara',
                'description' => 'Romige saus met pancetta, zwarte peper en Parmezaanse kaas',
                'price' => 15.50,
                'is_available' => true,
            ],
            [
                'category_id' => $pizza,
                'name' => 'Pizza Margherita',
                'description' => 'Tomatensaus, mozzarella en verse basilicum',
                'price' => 13.00,
                'is_available' => true,
            ],
            [
                'category_id' => $pizza,
                'name' => 'Pizza Diavola',
                'description' => 'Tomatensaus, mozzarella en pittige salami',
                'price' => 15.00,
                'is_available' => true,
            ],
            [
                'category_id' => $dranken,
                'name' => 'Coca-Cola',
                'description' => 'Gekoeld blikje of glas 330ml',
                'price' => 3.25,
                'is_available' => true,
            ],
            [
                'category_id' => $dranken,
                'name' => 'Spa Blauw',
                'description' => 'Stille mineraalwater 500ml',
                'price' => 2.75,
                'is_available' => false,
            ],
        ];

        foreach ($samples as $item) {
            if ($item['category_id']) {
                Dish::firstOrCreate(['name' => $item['name']], $item);
            }
        }
    }
}