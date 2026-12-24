<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HungerFood | Pasta met pit</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>

<body>

    <div class="announcement">
        GOOD FOOD. GOOD MOOD. EVERY DAY.
    </div>

    <nav>
        <a href="{{ route('home') }}" class="logo">HungerFood.</a>

        <div class="nav-links">
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="#over-ons">Over ons</a>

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

    <section class="hero">
        <div>
            <div class="label">
                Vers gemaakt. Vol smaak.
            </div>

            <h1>
                PASTA<br>
                MET<br>
                <span>PIT.</span>
            </h1>

            <p>
                Geen saaie happen. Alleen heerlijke pasta,
                rijke sauzen en smaken waar je blij van wordt.
            </p>

            <a href="{{ route('menu.index') }}" class="button">
                Ontdek ons menu →
            </a>
        </div>

        <div class="hero-art">
            <div class="art-circle">
                HUNGER<br>FOOD
            </div>

            <div class="sticker">
                100%<br>LEKKER
            </div>
        </div>
    </section>

    <section id="menu" class="menu">
        <div class="label">Een voorproefje</div>
        <h2>THE GOOD STUFF.</h2>

        <div class="menu-grid">
            @forelse ($dishes as $dish)
                <div class="menu-card">
                    <div>
                        <div class="label">
                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / {{ $dish->category?->name ?? 'Menu' }}
                        </div>
                        <h3>{{ $dish->name }}</h3>
                        <p>{{ $dish->description }}</p>
                    </div>
                    <div class="price">€ {{ number_format((float) $dish->price, 2, ',', '.') }}</div>
                </div>
            @empty
                <div class="menu-card">
                    <div>
                        <div class="label">Menu</div>
                        <h3>Binnenkort meer</h3>
                        <p>Er zijn momenteel geen beschikbare gerechten.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section id="over-ons" class="closing">
        <h2>HONGER? WIJ SNAPPEN JE.</h2>
        <p>Goed eten hoeft niet ingewikkeld te zijn.</p>
    </section>

    <footer>
        © {{ date('Y') }} HungerFood. Made for pasta lovers.
    </footer>

</body>
</html>