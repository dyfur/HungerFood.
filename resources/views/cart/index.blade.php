<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Winkelmandje | HungerFood</title>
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
        <h1>Winkelmandje</h1>

        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        @if (empty($items))
            <p>Je winkelmandje is nog leeg.</p>
            <a href="{{ route('menu.index') }}">Bekijk het menu</a>
        @else
            @foreach ($items as $item)
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: 0.75rem 0; border-bottom: 1px solid #ddd;">
                    <div>
                        <strong>{{ $item['dish']->name }}</strong>
                        <div>€ {{ number_format((float) $item['dish']->price, 2, ',', '.') }} per stuk</div>
                    </div>

                    <form method="POST" action="{{ route('cart.update', $item['dish']) }}" style="display: inline;">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="50">
                        <button type="submit">Bijwerken</button>
                    </form>

                    <form method="POST" action="{{ route('cart.remove', $item['dish']) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Verwijderen</button>
                    </form>

                    <div>
                        <strong>€ {{ number_format($item['line_total'], 2, ',', '.') }}</strong>
                    </div>
                </div>
            @endforeach

            <div style="margin-top: 1.5rem;">
                <p><strong>Subtotaal: € {{ number_format($subtotal, 2, ',', '.') }}</strong></p>
                <a href="{{ route('checkout.index') }}"
                    style="display: inline-block; margin-top: 0.75rem; padding: 0.65rem 1.25rem; background-color: #c83228; color: #ffffff; text-decoration: none; border-radius: 6px; font-weight: 600;">
                    Doorgaan naar afrekenen
                </a>
            </div>
        @endif
    </main>
</body>
</html>