<x-layouts::app :title="__('SHD-CONNECT')">
    <div class="grid gap-6 xl:grid-cols-[390px_1fr]">
        <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900"><h1 class="text-xl font-semibold">Déclarer un déplacement</h1>
            @if($households->isEmpty())<p class="mt-4 text-sm text-zinc-500">Créez d'abord un ménage pour enregistrer un déplacement.</p>
            @else
            <form method="POST" action="{{ route('displacement.store') }}" class="mt-5 space-y-4">@csrf
                <label class="block text-sm font-medium">Ménage<select name="household_id" required class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"><option value="">Sélectionner</option>@foreach($households as $household)<option value="{{ $household->id }}">{{ $household->reference }} — {{ $household->responsible_name }}</option>@endforeach</select></label>
                <div class="grid grid-cols-2 gap-3"><label class="text-sm font-medium">Province d'origine<input name="origin_province" class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label><label class="text-sm font-medium">Province de destination<input name="destination_province" required class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label></div>
                <label class="block text-sm font-medium">Localité d'origine<input name="origin_locality" required class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
                <label class="block text-sm font-medium">Localité de destination<input name="destination_locality" required class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
                <div class="grid grid-cols-2 gap-3"><label class="text-sm font-medium">Date<input type="date" name="displacement_date" required max="{{ now()->toDateString() }}" class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label><label class="text-sm font-medium">Personnes concernées<input type="number" name="people_affected" min="1" required class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label></div>
                <label class="block text-sm font-medium">Besoins prioritaires<textarea name="priority_needs" rows="3" class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></textarea></label>
                <label class="block text-sm font-medium">Motif<textarea name="reason" rows="2" class="mt-1 w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></textarea></label>
                <button class="w-full rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Enregistrer</button>
            </form>@endif
        </div>
        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700"><div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700"><h2 class="font-semibold">Historique des déplacements</h2></div>
            <div class="divide-y divide-zinc-100 dark:divide-zinc-800">@forelse($displacements as $displacement)<div class="px-5 py-4"><div class="flex justify-between gap-3"><p class="font-medium">{{ $displacement->origin_locality }} → {{ $displacement->destination_locality }}</p><span class="text-sm text-zinc-500">{{ $displacement->displacement_date->format('d/m/Y') }}</span></div><p class="mt-1 text-sm text-zinc-500">{{ $displacement->household?->reference }} · {{ $displacement->people_affected }} personne(s)</p></div>@empty<p class="px-5 py-10 text-center text-sm text-zinc-500">Aucun déplacement enregistré.</p>@endforelse</div>{{ $displacements->links() }}
        </div>
    </div>
</x-layouts::app>
