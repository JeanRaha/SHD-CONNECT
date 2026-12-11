<x-layouts::app :title="__('Dossier ménage')">
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm text-blue-700">{{ $household->reference }}</p><h1 class="mt-1 text-2xl font-semibold">{{ $household->responsible_name }}</h1></div><a href="{{ route('beneficiary.create') }}?household={{ $household->id }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Ajouter un membre</a></div>
        <div class="grid gap-4 md:grid-cols-3"><div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><p class="text-sm text-zinc-500">Zone</p><p class="mt-2 font-semibold">{{ collect([$household->province,$household->territory,$household->locality])->filter()->join(', ') }}</p></div><div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><p class="text-sm text-zinc-500">Localité actuelle</p><p class="mt-2 font-semibold">{{ $household->current_locality ?? 'Non indiquée' }}</p></div><div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700"><p class="text-sm text-zinc-500">Statut</p><p class="mt-2 font-semibold capitalize">{{ $household->status }}</p></div></div>
        <div class="grid gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
                <p class="text-sm text-zinc-500">Besoins déclarés</p>
                <p class="mt-2 whitespace-pre-line">{{ $household->declared_needs ?: 'Aucun besoin déclaré.' }}</p>
            </div>
            @can('update',$household)
            <form method="POST" action="{{ route('household.verify',$household) }}" class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
                @csrf @method('PATCH')
                <label class="text-sm font-medium">Statut de vérification
                    <select name="verification_status" class="mt-1 block w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                        @foreach(['declared'=>'Déclaré','pending_verification'=>'En vérification','verified'=>'Vérifié','needs_review'=>'À revoir'] as $value=>$label)
                            <option value="{{ $value }}" @selected($household->verification_status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                @if(auth()->user()->hasRole(['coordinator','supervisor','organization_admin','system_admin']))
                    <button class="mt-3 rounded-lg bg-blue-700 px-3 py-2 text-sm font-semibold text-white">Mettre à jour</button>
                @endif
            </form>
            @endcan
        </div>
        @can('view',$household)
        <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
            <form method="POST" action="{{ route('household.fast-id.generate',$household) }}" class="flex flex-wrap items-center justify-between gap-3">
                @csrf
                <div><p class="font-medium">Fast ID sécurisé</p><p class="text-sm text-zinc-500">Génère un jeton opaque révocable pour retrouver ce dossier.</p></div>
                <button class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-semibold dark:border-zinc-700">Générer / remplacer</button>
            </form>
            @if(session('fast_id_token'))
                <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">Jeton unique : <span class="font-mono font-bold">{{ session('fast_id_token') }}</span></div>
                <img src="{{ route('household.fast-id.qr',$household) }}" alt="QR Fast ID opaque" class="mt-3 h-44 w-44 rounded-lg border border-zinc-200 bg-white p-2">
            @endif
        </div>
        @endcan
        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"><div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700"><h2 class="font-semibold">Membres du ménage</h2></div>
            <div class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse($household->beneficiaries as $member)<a href="{{ route('beneficiary.show',$member) }}" class="flex items-center justify-between px-5 py-4"><div><p class="font-medium">{{ $member->first_name }} {{ $member->last_name }}</p><p class="text-sm text-zinc-500">{{ $member->relationship_to_head ?? 'Membre' }}</p></div><span class="text-sm font-semibold text-blue-700">Voir</span></a>@empty<p class="px-5 py-8 text-center text-sm text-zinc-500">Aucun membre enregistré.</p>@endforelse</div>
        </div>
    </div>
</x-layouts::app>
