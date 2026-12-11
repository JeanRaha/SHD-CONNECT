<x-layouts::app :title="__('Profil bénéficiaire')">
    <div class="mx-auto max-w-4xl space-y-6"><div class="flex items-center gap-5 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        @if($beneficiary->photo_path)<img src="{{ Storage::url($beneficiary->photo_path) }}" alt="" class="h-20 w-20 rounded-full object-cover">@else<div class="grid h-20 w-20 place-items-center rounded-full bg-blue-50 text-xl font-semibold text-blue-700">{{ strtoupper(substr($beneficiary->first_name,0,1).substr($beneficiary->last_name,0,1)) }}</div>@endif
        <div><p class="text-sm text-blue-700">{{ $beneficiary->reference }} · {{ $beneficiary->household?->reference }}</p><h1 class="mt-1 text-2xl font-semibold">{{ $beneficiary->first_name }} {{ $beneficiary->last_name }}</h1><p class="mt-1 text-sm text-zinc-500">{{ $beneficiary->relationship_to_head ?? 'Membre du ménage' }}</p></div>
    </div>
    @can('view',$beneficiary)
    <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700">
        <form method="POST" action="{{ route('beneficiary.fast-id.generate',$beneficiary) }}" class="flex flex-wrap items-center justify-between gap-3">@csrf
            <div><p class="font-medium">Fast ID du bénéficiaire</p><p class="text-sm text-zinc-500">Jeton opaque révocable, sans données personnelles dans le QR futur.</p></div>
            <button class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-semibold dark:border-zinc-700">Générer / remplacer</button>
        </form>
        @if(session('fast_id_token'))<div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">Jeton unique : <span class="font-mono font-bold">{{ session('fast_id_token') }}</span></div>@endif
        @if(session('fast_id_token'))<img src="{{ route('beneficiary.fast-id.qr',$beneficiary) }}" alt="QR Fast ID opaque" class="mt-3 h-44 w-44 rounded-lg border border-zinc-200 bg-white p-2">@endif
    </div>
    @endcan
    @if($possibleDuplicates->isNotEmpty())
    <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
        <p class="font-semibold">Doublons potentiels à examiner</p>
        <p class="mt-1">Ces dossiers ont des éléments similaires. Aucun dossier n’a été fusionné automatiquement.</p>
        <div class="mt-3 space-y-1">@foreach($possibleDuplicates as $duplicate)<a href="{{ route('beneficiary.show',$duplicate) }}" class="block font-medium underline">{{ $duplicate->reference }} — {{ $duplicate->first_name }} {{ $duplicate->last_name }}</a>@endforeach</div>
    </div>
    @endif
    @can('update',$beneficiary)<form method="POST" enctype="multipart/form-data" action="{{ route('beneficiary.update',$beneficiary) }}" class="grid gap-5 rounded-xl border border-zinc-200 bg-white p-6 sm:grid-cols-2 dark:border-zinc-700 dark:bg-zinc-900">@csrf @method('PATCH')
        <label class="space-y-2 text-sm font-medium">Prénom<input name="first_name" value="{{ $beneficiary->first_name }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label><label class="space-y-2 text-sm font-medium">Nom<input name="last_name" value="{{ $beneficiary->last_name }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
        <label class="space-y-2 text-sm font-medium">Date de naissance<input type="date" name="date_of_birth" value="{{ $beneficiary->date_of_birth?->toDateString() }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label><label class="space-y-2 text-sm font-medium">Lien<input name="relationship_to_head" value="{{ $beneficiary->relationship_to_head }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
        <label class="space-y-2 text-sm font-medium sm:col-span-2">Vulnérabilité<textarea name="vulnerability_notes" rows="3" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950">{{ $beneficiary->vulnerability_notes }}</textarea></label>
        <label class="space-y-2 text-sm font-medium">Âge approximatif<input type="number" name="approximate_age" min="0" max="150" value="{{ $beneficiary->approximate_age }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
        <label class="space-y-2 text-sm font-medium">Besoins déclarés<textarea name="declared_needs" rows="2" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950">{{ $beneficiary->declared_needs }}</textarea></label>
        <label class="space-y-2 text-sm font-medium">Statut<select name="status" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"><option value="active" @selected($beneficiary->status==='active')>Actif</option><option value="inactive" @selected($beneficiary->status==='inactive')>Inactif</option></select></label>
        @if(auth()->user()->hasRole(['coordinator','supervisor','organization_admin','system_admin']))
        <label class="space-y-2 text-sm font-medium">Vérification<select name="verification_status" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950">@foreach(['declared'=>'Déclaré','pending_verification'=>'En vérification','verified'=>'Vérifié','needs_review'=>'À revoir'] as $value=>$label)<option value="{{ $value }}" @selected($beneficiary->verification_status === $value)>{{ $label }}</option>@endforeach</select></label>
        @endif
        <label class="space-y-2 text-sm font-medium">Nouvelle photo<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full"></label>
        <label class="flex items-center gap-3 text-sm sm:col-span-2"><input type="checkbox" name="has_disability" value="1" @checked($beneficiary->has_disability)><span>Situation de handicap déclarée</span></label>
        <div class="sm:col-span-2"><button class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Enregistrer les modifications</button></div>
    </form>@endcan
    </div>
</x-layouts::app>
