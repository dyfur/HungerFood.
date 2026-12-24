<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bestelling #{{ $order->id }} | HungerFood</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('home') }}" class="logo">HungerFood.</a>
        <div class="nav-links">
            <a href="{{ route('menu.index') }}">Terug naar menu</a>
        </div>
    </nav>

    <main style="max-width: 900px; margin: 2rem auto; padding: 0 1.5rem;">
        <h1>Bestelling #{{ $order->id }}</h1>

        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        <p><strong>Status:</strong> {{ $order->status }}</p>
        <p><strong>Naam:</strong> {{ $order->customer_name }}</p>
        <p><strong>Bezorgadres:</strong> {{ $order->address }} {{ $order->house_number }}, {{ $order->postcode }} {{ $order->city }}</p>

        <h2>Gerechten</h2>
        <ul>
            @foreach ($order->items as $item)
                <li>{{ $item->quantity }}x {{ $item->dish->name ?? 'Gerecht' }} — € {{ number_format((float) $item->line_total, 2, ',', '.') }}</li>
            @endforeach
        </ul>

        <p>Subtotaal: € {{ number_format((float) $order->subtotal, 2, ',', '.') }}</p>
        <p>Bezorgkosten: € {{ number_format((float) $order->delivery_fee, 2, ',', '.') }}</p>
        <p><strong>Totaal: € {{ number_format((float) $order->total, 2, ',', '.') }}</strong></p>
    </main>
</body>
</html>