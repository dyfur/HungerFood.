<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Models\Order;
use App\Http\Controllers\OwnerDishController;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $dishes = Dish::with('category')
        ->where('is_available', true)
        ->orderBy('category_id')
        ->orderBy('name')
        ->get();

    return view('home', compact('dishes'));
})->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

/*
|--------------------------------------------------------------------------
| Scherm per rol na inloggen
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    return match ($user->role ?? null) {
        'owner' => redirect()->route('owner.dishes.index'),
        'kitchen' => redirect()->route('kitchen.index'),
        'delivery' => redirect()->route('delivery.index'),
        default => redirect()->route('menu.index'), // or redirect()->route('home')
    };
})->middleware('auth')->name('dashboard');
/*
|--------------------------------------------------------------------------
| Eigenaar (alleen met rol 'owner')
|--------------------------------------------------------------------------
*/
Route::prefix('owner')
    ->name('owner.')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::get('/dishes', [OwnerDishController::class, 'index'])->name('dishes.index');
        Route::post('/dishes', [OwnerDishController::class, 'store'])->name('dishes.store');
        Route::put('/dishes/{dish}', [OwnerDishController::class, 'update'])->name('dishes.update');
        Route::patch('/dishes/{dish}/availability', [OwnerDishController::class, 'toggleAvailability'])->name('dishes.availability');
        Route::delete('/dishes/{dish}', [OwnerDishController::class, 'destroy'])->name('dishes.destroy');
    });



Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [OrderController::class, 'cart'])->name('index');
    Route::post('/add/{dish}', [OrderController::class, 'addToCart'])->name('add');
    Route::patch('/item/{dish}', [OrderController::class, 'updateCartItem'])->name('update');
    Route::delete('/item/{dish}', [OrderController::class, 'removeCartItem'])->name('remove');
});

Route::get('/checkout', [OrderController::class, 'checkoutForm'])->name('checkout.index');
Route::post('/checkout', [OrderController::class, 'storeOrder'])->name('checkout.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

/*
|--------------------------------------------------------------------------
| Keuken en bezorger (basis voor stap 1, wordt in stap 2 gevuld)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kitchen'])->group(function () {
    Route::get('/kitchen', function () {
        $orders = Order::with('items.dish')
            ->whereIn('status', ['pending', 'preparing'])
            ->latest()
            ->get();

        return view('kitchen.index', compact('orders'));
    })->name('kitchen.index');

    Route::patch('/kitchen/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('kitchen.orders.status');
});

Route::middleware(['auth', 'role:delivery'])->group(function () {
    Route::get('/delivery', function () {
        $orders = Order::with('items.dish')
            ->whereIn('status', ['preparing', 'out_for_delivery'])
            ->latest()
            ->get();

        return view('delivery.index', compact('orders'));
    })->name('delivery.index');

    Route::patch('/delivery/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('delivery.orders.status');
});

