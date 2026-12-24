<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;

class OwnerDishController extends Controller
{
    public function index()
    {
        $dishes = Dish::with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('owner.dishes.index', compact('dishes', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        Dish::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('owner.dishes.index')->with('status', 'Gerecht toegevoegd.');
    }

    public function update(Request $request, Dish $dish)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $dish->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('owner.dishes.index')->with('status', 'Gerecht bijgewerkt.');
    }

    public function toggleAvailability(Dish $dish)
    {
        $dish->update([
            'is_available' => ! $dish->is_available,
        ]);

        return redirect()->route('owner.dishes.index')->with('status', 'Beschikbaarheid aangepast.');
    }
    public function destroy(Dish $dish)
    {
        $dish->delete();

        return redirect()->route('owner.dishes.index')->with('status', 'Gerecht verwijderd.');
    }
}