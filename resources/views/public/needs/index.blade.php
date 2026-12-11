<x-layouts::app :title="__('Besoins')">
    <div class="grid gap-6 xl:grid-cols-[390px_1fr]">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
            <h1 class="text-xl font-semibold">Évaluer un besoin</h1>
            <form method="POST" action="{{ route('needs.store') }}" class="mt-5 space-y-4">@csrf
                <select name="household_id" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="">Ménage (facultatif)</option>@foreach($households as $household)<option value="{{ $household->id }}">{{ $household->reference }}</option>@endforeach</select>
                <select name="beneficiary_id" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="">Personne (facultatif)</option>@foreach($beneficiaries as $beneficiary)<option value="{{ $beneficiary->id }}">{{ $beneficiary->reference }} · {{ $beneficiary->first_name }} {{ $beneficiary->last_name }}</option>@endforeach</select>
                <select name="category" required class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">@foreach(['food'=>'Alimentation','shelter'=>'Abri','health'=>'Santé','protection'=>'Protection','water_sanitation'=>'Eau/Hygiène','education'=>'Éducation','social_support'=>'Soutien social','other'=>'Autre'] as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select>
                <select name="source" required class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="declared">Déclaré</option><option value="evaluated">Évalué</option><option value="verified">Vérifié</option></select>
                <select name="priority" required class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="low">Faible</option><option value="medium" selected>Moyenne</option><option value="high">Élevée</option><option value="critical">Critique</option></select>
                <select name="status" required class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="pending">En attente</option><option value="accepted">Accepté</option><option value="rejected">Rejeté</option><option value="covered">Couvert</option></select>
                <textarea name="details" rows="4" placeholder="Détails strictement nécessaires" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                <button class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Enregistrer</button>
            </form>
            <hr class="my-5 border-zinc-200 dark:border-zinc-700">
            <form method="POST" action="{{ route('consents.store') }}" class="space-y-3">@csrf
                <h2 class="font-semibold">Information / consentement</h2>
                <input name="purpose" required maxlength="120" placeholder="Finalité" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
                <select name="basis" class="w-full rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950"><option value="consent">Consentement</option><option value="legitimate_mission">Mission légitime</option><option value="legal_obligation">Obligation légale</option></select>
                <button class="w-full rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold dark:border-zinc-700">Tracer</button>
            </form>
        </div>
        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"><div class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse($needs as $need)<div class="px-5 py-4"><div class="flex justify-between gap-3"><p class="font-medium">{{ str_replace('_',' ', $need->category) }}</p><span class="text-xs font-semibold">{{ ucfirst($need->source) }} · {{ ucfirst($need->status) }}</span></div><p class="mt-1 text-sm text-zinc-500">{{ $need->details ?: 'Sans détail.' }}</p></div>@empty<p class="px-5 py-10 text-center text-sm text-zinc-500">Aucune évaluation enregistrée.</p>@endforelse</div>{{ $needs->links() }}</div>
    </div>
</x-layouts::app>
