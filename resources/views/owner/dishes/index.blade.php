<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eigenaar Menu Beheer | HungerFood</title>
    <link rel="stylesheet" href="{{ asset('css/hungerfood.css') }}">
</head>
<body class="owner-page">
    <div class="top-bar">
        <div>
            <h1>HungerFood — Gerechten Beheren</h1>
        </div>
        <div class="top-bar-actions">
            <a href="{{ route('home') }}">Home</a> ·
            <a href="{{ route('menu.index') }}">Bekijk Menu</a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">Uitloggen</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="panel">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel">
        <h2>Nieuw gerecht toevoegen</h2>
        <form action="{{ route('owner.dishes.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div>
                    <label for="name">Naam</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div>
                    <label for="category_id">Categorie</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="price">Prijs (€)</label>
                    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required>
                </div>

                <div>
                    <label for="description">Beschrijving</label>
                    <input id="description" type="text" name="description" value="{{ old('description') }}" required>
                </div>

                <div class="checkbox-wrap">
                    <input id="is_available" type="checkbox" name="is_available" value="1" checked>
                    <label for="is_available" class="checkbox-label">Beschikbaar</label>
                </div>

                <div>
                    <button type="submit">Toevoegen</button>
                </div>
            </div>
        </form>
    </div>

    <h2>Bestaande gerechten</h2>

    @foreach ($dishes as $dish)
        <div class="dish-card">
            <span class="badge">
                {{ $dish->category?->name ?? 'Geen categorie' }} ·
                {{ $dish->is_available ? 'Beschikbaar' : 'Niet beschikbaar' }}
            </span>

            <form action="{{ route('owner.dishes.update', $dish) }}" method="POST" class="dish-update-form">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div>
                        <label>Naam</label>
                        <input type="text" name="name" value="{{ old('name', $dish->name) }}" required>
                    </div>

                    <div>
                        <label>Categorie</label>
                        <select name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($dish->category_id == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Prijs (€)</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $dish->price) }}" required>
                    </div>

                    <div>
                        <label>Beschrijving</label>
                        <input type="text" name="description" value="{{ old('description', $dish->description) }}" required>
                    </div>

                    <div class="checkbox-wrap">
                        <input type="checkbox" name="is_available" value="1" @checked($dish->is_available)>
                        <label class="checkbox-label">Beschikbaar</label>
                    </div>

                    <div>
                        <button type="submit">Opslaan</button>
                    </div>
                </div>
            </form>

            <form action="{{ route('owner.dishes.destroy', $dish) }}" method="POST" class="actions" onsubmit="return confirm('Weet je zeker dat je dit gerecht wilt verwijderen?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="danger">Verwijderen</button>
            </form>

            <form action="{{ route('owner.dishes.availability', $dish) }}" method="POST" class="actions">
                @csrf
                @method('PATCH')
                <button type="submit" class="secondary">
                    {{ $dish->is_available ? 'Zet op niet beschikbaar' : 'Zet op beschikbaar' }}
                </button>
            </form>
        </div>
    @endforeach
</body>
</html>