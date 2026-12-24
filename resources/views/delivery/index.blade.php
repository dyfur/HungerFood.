<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bezorging | HungerFood</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>
<body>
    <div class="announcement">
        BEZORGOVERZICHT • HUNGERFOOD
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
        <h1>Bezorgscherm</h1>
        <p>Ingelogd als: <strong>{{ auth()->user()->name ?? 'Bezorger' }}</strong> ({{ auth()->user()->role ?? 'delivery' }})</p>

        <div style="margin-top: 1.5rem; padding: 1.25rem; border: 1px solid #ddd; border-radius: 8px;">
    <h2>Klaar voor bezorging</h2>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @forelse ($orders as $order)
        <div style="padding: 0.75rem 0; border-bottom: 1px solid #eee;">
            <strong>Bestelling #{{ $order->id }}</strong> — Status: <strong>{{ $order->status }}</strong>
            <div>Adres: {{ $order->address }} {{ $order->house_number }}, {{ $order->postcode }} {{ $order->city }}</div>
            <div>Totaal: € {{ number_format((float) $order->total, 2, ',', '.') }}</div>

            <form method="POST" action="{{ route('delivery.orders.status', $order) }}" style="display: inline; margin-top: 0.5rem;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="out_for_delivery">
                <button type="submit">Onderweg</button>
            </form>

            <form method="POST" action="{{ route('delivery.orders.status', $order) }}" style="display: inline; margin-top: 0.5rem;">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="delivered">
                <button type="submit">Bezorgd</button>
            </form>
        </div>
    @empty
        <p>Er zijn momenteel geen bezorgbestellingen.</p>
    @endforelse
</div>
    </main>
</body>
</html>