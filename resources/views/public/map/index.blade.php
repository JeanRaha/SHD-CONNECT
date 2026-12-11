<x-layouts::app :title="__('Carte analytique')">
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm text-blue-700">Cartographie agrégée</p><h1 class="mt-1 text-2xl font-semibold">Zones de besoins fictives</h1></div><span class="rounded-full border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">Données de démonstration — précision réduite</span></div>
        <form method="GET" class="flex gap-3"><select name="category" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="">Toutes les catégories</option>@foreach($categories as $category)<option value="{{ $category->category }}" @selected(request('category') === $category->category)>{{ $category->category }}</option>@endforeach</select><button class="rounded-lg border border-zinc-300 px-4 text-sm font-semibold dark:border-zinc-700">Filtrer</button></form>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($zoneCounts as $zone)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900"><p class="text-sm text-zinc-500">{{ $zone->province ?: 'Zone inconnue' }} · {{ $zone->territory ?: 'Agrégé' }}</p><p class="mt-2 text-xl font-semibold">{{ str_replace('_',' ', $zone->category) }}</p><div class="mt-4 h-2 overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800"><div class="h-2 rounded-full bg-blue-600" style="width: {{ $zoneCounts->max('total') ? min(100, ($zone->total / $zoneCounts->max('total')) * 100) : 0 }}%"></div></div><p class="mt-2 text-sm text-zinc-500">{{ $zone->total }} signalement(s) agrégé(s)</p></div>
            @empty
            <p class="md:col-span-3 rounded-xl border border-zinc-200 px-5 py-10 text-center text-sm text-zinc-500 dark:border-zinc-700">Aucune zone agrégée disponible.</p>
            @endforelse
        </div>
    </div>
</x-layouts::app>
