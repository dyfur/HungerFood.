<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">

    <title>Menu | HungerFood</title>
</head>

<body>

    @php
        $cartCount = array_sum(session('cart', []));
    @endphp

    <div class="announcement">
        GOOD FOOD. GOOD MOOD. EVERY DAY.
    </div>

    <nav>
        <a href="{{ route('home') }}" class="logo">HungerFood.</a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('cart.index') }}">Winkelmandje ({{ $cartCount }})</a>

            @if (Route::has('login'))
                @auth
                    @if (Route::has('dashboard'))
                        <a href="{{ route('dashboard') }}" class="login">
                            Mijn account
                        </a>
                    @endif
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit">Uitloggen</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}">Inloggen</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="login">
                            Account maken
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <section class="menu-page">
        <div class="label">Volledig overzicht</div>
        <h1>ONS MENU.</h1>

        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        @if (session('error'))
            <p>{{ session('error') }}</p>
        @endif

        @forelse ($groupedDishes as $categoryName => $dishes)
            <h2 class="category-heading">{{ $categoryName }}</h2>

            <div class="menu-grid">
                @foreach ($dishes as $dish)
                    <div class="menu-card">
                        <div>
                            <div class="label">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $categoryName }}
                            </div>
                            <h3>{{ $dish->name }}</h3>
                            <p>{{ $dish->description }}</p>
                        </div>

                        <div class="price">€ {{ number_format((float) $dish->price, 2, ',', '.') }}</div>

                        @if ($dish->is_available)
                            <form method="POST" action="{{ route('cart.add', $dish) }}" style="margin-top: 0.75rem;">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1" max="50" aria-label="Aantal" style="width: 64px;">
                                <button type="submit">In winkelmandje</button>
                            </form>
                        @else
                            <p style="margin-top: 0.75rem;">Niet beschikbaar</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @empty
            <div class="menu-grid">
                <div class="menu-card">
                    <div>
                        <div class="label">Menu</div>
                        <h3>Binnenkort meer</h3>
                        <p>Er zijn momenteel geen beschikbare gerechten.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </section>

    <footer>
        © {{ date('Y') }} HungerFood. Made for pasta lovers.
    </footer>

</body>
</html>