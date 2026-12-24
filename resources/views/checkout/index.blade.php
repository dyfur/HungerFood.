<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afrekenen | HungerFood</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('home') }}" class="logo">HungerFood.</a>
        <div class="nav-links">
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('cart.index') }}">Winkelmandje</a>
        </div>
    </nav>

    <main style="max-width: 900px; margin: 2rem auto; padding: 0 1.5rem;">
        <h1>Afrekenen</h1>

        @if ($errors->any())
            <ul style="color: #b91c1c; margin-bottom: 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf

            <div style="margin-bottom: 0.75rem;">
                <label for="customer_name">Naam</label><br>
                <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
            </div>

            <div style="margin-bottom: 0.75rem;">
                <label for="postcode">Postcode</label><br>
                <input id="postcode" type="text" name="postcode" value="{{ old('postcode') }}" required>
            </div>

            <div style="margin-bottom: 0.75rem;">
                <label for="house_number">Huisnummer</label><br>
                <input id="house_number" type="text" name="house_number" value="{{ old('house_number') }}" required>
            </div>

            <div style="margin-bottom: 0.75rem;">
                <label for="address">Adres</label><br>
                <input id="address" type="text" name="address" value="{{ old('address') }}" required>
            </div>

            <div style="margin-bottom: 1rem;">
                <label for="city">Plaats</label><br>
                <input id="city" type="text" name="city" value="{{ old('city') }}" required>
            </div>

            <h2>Overzicht</h2>
            <ul>
                @foreach ($items as $item)
                    <li>{{ $item['quantity'] }}x {{ $item['dish']->name }} — € {{ number_format($item['line_total'], 2, ',', '.') }}</li>
                @endforeach
            </ul>

            <p>Subtotaal: € {{ number_format($subtotal, 2, ',', '.') }}</p>
            <p>Bezorgkosten: € {{ number_format($deliveryFee, 2, ',', '.') }}</p>
            <p><strong>Totaal: € {{ number_format($total, 2, ',', '.') }}</strong></p>

            <button type="submit">Bestelling plaatsen</button>
        </form>
    </main>
</body>
</html>