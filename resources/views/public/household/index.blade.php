<x-layouts::app :title="__('SHD-CONNECT')">
    <div class="space-y-6">
        <div class="flex items-end justify-between gap-4">
            <div><p class="text-sm text-blue-700">Gestion des ménages</p><h1 class="mt-1 text-2xl font-semibold">Ménages</h1></div>
            @can('create', App\Models\Household::class)
                <a href="{{ route('household.create') }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">Ajouter un ménage</a>
            @endcan
        </div>
        <form method="POST" action="{{ route('fast-id.lookup') }}" class="flex gap-3 rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            @csrf
            <input name="token" required minlength="16" maxlength="128" placeholder="Fast ID opaque" class="flex-1 rounded-lg border-zinc-300 text-sm font-mono dark:border-zinc-700 dark:bg-zinc-950">
            <button class="rounded-lg bg-zinc-900 px-4 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Retrouver</button>
        </form>
        @error('token')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
        <form method="GET" class="grid gap-3 rounded-xl border border-zinc-200 bg-white p-4 sm:grid-cols-[1fr_180px_140px_auto] dark:border-zinc-700 dark:bg-zinc-900">
            <input name="search" value="{{ request('search') }}" placeholder="Référence, responsable ou localité" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <input name="province" value="{{ request('province') }}" placeholder="Province" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <select name="status" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="">Tous les statuts</option><option value="active" @selected(request('status')==='active')>Actif</option><option value="inactive" @selected(request('status')==='inactive')>Inactif</option></select>
            <button class="rounded-lg border border-zinc-300 px-4 text-sm font-semibold dark:border-zinc-700">Filtrer</button>
        </form>
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-950"><tr><th class="px-5 py-3 text-left">Référence</th><th class="px-5 py-3 text-left">Responsable</th><th class="px-5 py-3 text-left">Zone</th><th class="px-5 py-3 text-left">Membres</th><th class="px-5 py-3 text-left">Statut</th><th></th></tr></thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($households as $household)
                        <tr><td class="px-5 py-4 font-semibold text-blue-700">{{ $household->reference }}</td><td class="px-5 py-4">{{ $household->responsible_name }}</td><td class="px-5 py-4 text-zinc-500">{{ collect([$household->province,$household->territory,$household->locality])->filter()->join(', ') }}</td><td class="px-5 py-4">{{ $household->beneficiaries_count }}</td><td class="px-5 py-4"><span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($household->status) }}</span></td><td class="px-5 py-4 text-right"><a href="{{ route('household.show',$household) }}" class="font-semibold text-blue-700">Voir</a></td></tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-zinc-500">Aucun ménage trouvé.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $households->links() }}
    </div>
</x-layouts::app>
