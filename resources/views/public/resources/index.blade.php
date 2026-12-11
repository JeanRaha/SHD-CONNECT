<x-layouts::app :title="__('Ressources')">
    <div class="grid gap-6 xl:grid-cols-[390px_1fr]">
        <div class="space-y-6">
            @if(auth()->user()->hasRole(['organization_admin','coordinator','supervisor','system_admin']))
            <form method="POST" action="{{ route('resources.categories.store') }}" class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">@csrf<h1 class="text-lg font-semibold">Créer une ressource / stock</h1>
                <input name="organization_id" type="number" required placeholder="ID organisation vérifiée" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <input name="name" required placeholder="Nom de la ressource" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <input name="unit" required value="unit" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <input name="location" placeholder="Site / dépôt" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <input name="quantity" type="number" min="0" step="0.01" value="0" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <button class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Enregistrer</button>
            </form>
            @endif
            <form method="POST" action="{{ route('resources.movements.store') }}" class="space-y-3 rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">@csrf<h2 class="font-semibold">Mouvement de stock</h2>
                <input name="resource_stock_id" type="number" required placeholder="ID du stock" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <select name="type" required class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="entry">Entrée</option><option value="exit">Sortie</option><option value="transfer">Transfert</option><option value="distribution">Distribution</option></select>
                <input name="quantity" type="number" required min="0.01" step="0.01" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <textarea name="note" rows="2" placeholder="Note opérationnelle" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                <button class="w-full rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold dark:border-zinc-700">Rapprocher le stock</button>
            </form>
        </div>
        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"><div class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse($stocks as $stock)<div class="px-5 py-4"><div class="flex justify-between"><p class="font-medium">{{ $stock->category?->name }}</p><p class="font-semibold">{{ number_format($stock->quantity,2) }} {{ $stock->category?->unit }}</p></div><p class="mt-1 text-sm text-zinc-500">{{ $stock->location ?: 'Site non renseigné' }}</p></div>@empty<p class="px-5 py-10 text-center text-sm text-zinc-500">Aucun stock.</p>@endforelse</div>{{ $stocks->links() }}</div>
    </div>
</x-layouts::app>
