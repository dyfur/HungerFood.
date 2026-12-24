<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function cart(Request $request): View
    {
        $cart = $request->session()->get('cart', []);
        $dishIds = array_keys($cart);

        $dishes = Dish::whereIn('id', $dishIds)->get()->keyBy('id');
        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $dishId => $qty) {
            $dish = $dishes->get((int) $dishId);
            if (! $dish) {
                continue;
            }

            $quantity = max(1, (int) $qty);
            $lineTotal = (float) $dish->price * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'dish' => $dish,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }

    public function addToCart(Request $request, Dish $dish): RedirectResponse
    {
        if (! $dish->is_available) {
            return back()->with('error', 'Dit gerecht is momenteel niet beschikbaar.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $addQty = $validated['quantity'] ?? 1;
        $cart = $request->session()->get('cart', []);
        $currentQty = (int) ($cart[$dish->id] ?? 0);

        $cart[$dish->id] = min(50, $currentQty + $addQty);
        $request->session()->put('cart', $cart);

        return back()->with('status', "{$dish->name} toegevoegd aan je winkelmandje.");
    }

    public function updateCartItem(Request $request, Dish $dish): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $cart = $request->session()->get('cart', []);
        $qty = $validated['quantity'];

        if ($qty === 0) {
            unset($cart[$dish->id]);
        } else {
            $cart[$dish->id] = $qty;
        }

        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Winkelmandje bijgewerkt.');
    }

    public function removeCartItem(Request $request, Dish $dish): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$dish->id]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('status', 'Gerecht verwijderd uit winkelmandje.');
    }

    public function checkoutForm(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Je winkelmandje is leeg.');
        }

        $dishes = Dish::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $dishId => $qty) {
            $dish = $dishes->get((int) $dishId);
            if (! $dish || ! $dish->is_available) {
                continue;
            }

            $quantity = max(1, (int) $qty);
            $lineTotal = (float) $dish->price * $quantity;
            $subtotal += $lineTotal;

            $items[] = [
                'dish' => $dish,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Geen beschikbare gerechten in je winkelmandje.');
        }

        $deliveryFee = 2.50;
        $total = $subtotal + $deliveryFee;

        return view('checkout.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Je winkelmandje is leeg.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'postcode' => ['required', 'string', 'max:10'],
            'house_number' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
        ]);

        $dishes = Dish::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $orderLines = [];
        $subtotal = 0.0;

        foreach ($cart as $dishId => $qty) {
            $dish = $dishes->get((int) $dishId);
            if (! $dish || ! $dish->is_available) {
                return redirect()->route('cart.index')->with('error', 'Een gerecht in je mandje is niet meer beschikbaar.');
            }

            $quantity = max(1, (int) $qty);
            $unitPrice = (float) $dish->price;
            $lineTotal = $unitPrice * $quantity;
            $subtotal += $lineTotal;

            $orderLines[] = [
                'dish' => $dish,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        }

        $deliveryFee = 2.50;
        $total = $subtotal + $deliveryFee;

        $order = DB::transaction(function () use ($request, $validated, $orderLines, $subtotal, $deliveryFee, $total) {
            $order = Order::create([
                'user_id' => $request->user()?->id,
                'customer_name' => $validated['customer_name'],
                'postcode' => strtoupper(trim($validated['postcode'])),
                'house_number' => trim($validated['house_number']),
                'address' => trim($validated['address']),
                'city' => trim($validated['city']),
                'distance_km' => null,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($orderLines as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'dish_id' => $line['dish']->id,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                ]);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Bestelling geplaatst!');
    }

    public function updateStatus(Request $request, Order $order): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
        'status' => ['required', 'in:pending,preparing,out_for_delivery,delivered'],
    ]);

    $order->update(['status' => $validated['status']]);

    return back()->with('status', "Bestelling #{$order->id} status bijgewerkt naar {$validated['status']}.");
}

    public function show(Order $order): View
    {
        $order->load('items.dish');

        return view('orders.show', compact('order'));
    }
}