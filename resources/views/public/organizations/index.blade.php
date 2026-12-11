<x-layouts::app :title="__('Organisations')">
    <div class="space-y-6">
        <div><p class="text-sm text-blue-700">Multi-organisations</p><h1 class="mt-1 text-2xl font-semibold">Organisations partenaires</h1></div>
        @if(auth()->user()->hasRole(['organization_admin','system_admin']))
        <form method="POST" action="{{ route('organizations.store') }}" class="grid gap-3 rounded-xl border border-zinc-200 bg-white p-5 sm:grid-cols-4 dark:border-zinc-700 dark:bg-zinc-900">@csrf
            <input name="name" required placeholder="Nom de l’organisation" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <select name="type" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="humanitarian">Humanitaire</option><option value="government">Institution publique</option><option value="health">Santé</option><option value="social">Social</option><option value="partner">Partenaire</option></select>
            <input name="country" value="RDC" required class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <button class="rounded-lg bg-blue-700 px-4 text-sm font-semibold text-white">Créer</button>
        </form>
        @endif
        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
            @forelse($organizations as $organization)<div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 px-5 py-4 dark:border-zinc-800"><div><p class="font-semibold">{{ $organization->name }}</p><p class="mt-1 text-sm text-zinc-500">{{ $organization->code }} · {{ $organization->memberships_count }} membre(s)</p></div><span class="rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700">{{ ucfirst($organization->status) }}</span></div>@empty<p class="px-5 py-10 text-center text-sm text-zinc-500">Aucune organisation enregistrée.</p>@endforelse
        </div>{{ $organizations->links() }}
    </div>
</x-layouts::app>
