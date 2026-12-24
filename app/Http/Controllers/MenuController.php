<?php

namespace App\Http\Controllers;

use App\Models\Dish;

class MenuController extends Controller
{
    public function index()
    {
        $groupedDishes = Dish::with('category')
            ->where('is_available', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($dish) => $dish->category?->name ?? 'Overig');

        return view('menu.index', compact('groupedDishes'));
    }
}