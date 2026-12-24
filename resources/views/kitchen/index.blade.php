<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keuken | HungerFood</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>
<body>
    <div class="announcement">
        KEUKENOVERZICHT • HUNGERFOOD
    </div>

    <nav>
        <a href="{{ route('home') }}" class="logo">HungerFood.</a>

        <div class="nav-links">
            <a href="{{ route('menu.index') }}">Menu</a>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">Uitloggen</button>
                </form>
            @endif
        </div>
    </nav>

    <main style="max-width: 1000px; margin: 2rem auto; padding: 0 1.5rem;">
        <h1>Keukenscherm</h1>
        <p>Ingelogd als: <strong>{{ auth()->user()->name ?? 'Keuken' }}</strong> ({{ auth()->user()->role ?? 'kitchen' }})</p>

        <div style="margin-top: 1.5rem; padding: 1.25rem; border: 1px solid #ddd; border-radius: 8px;">
            <h2>Binnenkomende bestellingen</h2>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @forelse ($orders as $order)
        <div style="padding: 0.75rem 0; border-bottom: 1px solid #eee;">
            <strong>Bestelling #{{ $order->id }}</strong> — Status: <strong>{{ $order->status }}</strong>
            <ul>
                @foreach ($order->items as $item)
                    <li>{{ $item->quantity }}x {{ $item->dish->name ?? 'Gerecht' }}</li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('kitchen.orders.status', $order) }}" style="display: inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="preparing">
                <button type="submit">Start bereiding</button>
            </form>

            <form method="POST" action="{{ route('kitchen.orders.status', $order) }}" style="display: inline;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="out_for_delivery">
                <button type="submit">Klaar voor bezorging</button>
            </form>
        </div>
    @empty
        <p>Er zijn momenteel geen bestellingen voor de keuken.</p>
    @endforelse
</div>
    </main>
</body>
</html>