<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-4">
        <div>
            <h1 class="text-2xl font-bold">Hoi {{ $user->name }}</h1>
            <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                Welkom bij HungerFood. Bekijk ons actuele menu of ga terug naar de homepagina.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <a href="{{ route('menu.index') }}" class="rounded-xl border border-neutral-200 p-6 transition hover:border-neutral-400 dark:border-neutral-700">
                <h2 class="text-lg font-semibold">Bekijk het menu</h2>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Ontdek alle beschikbare pasta's en gerechten per categorie.
                </p>
            </a>

            <a href="{{ route('home') }}" class="rounded-xl border border-neutral-200 p-6 transition hover:border-neutral-400 dark:border-neutral-700">
                <h2 class="text-lg font-semibold">Naar de homepagina</h2>
                <p class="mt-1 text-sm text-neutral-600 dark:text-neutral-400">
                    Terug naar het overzicht op de voorpagina.
                </p>
            </a>
        </div>
    </div>
</x-layouts::app>