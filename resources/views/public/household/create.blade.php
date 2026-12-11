<x-layouts::app :title="__('Créer un ménage')">
    <div class="mx-auto max-w-3xl space-y-6">
        <div><p class="text-sm text-blue-700">Enregistrement</p><h1 class="mt-1 text-2xl font-semibold">Créer un ménage</h1></div>
        @if ($errors->any())<div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('household.store') }}" class="grid gap-5 rounded-xl border border-zinc-200 bg-white p-6 sm:grid-cols-2 dark:border-zinc-700 dark:bg-zinc-900">
            @csrf
            <label class="space-y-2 text-sm font-medium sm:col-span-2">Nom du responsable<input name="responsible_name" value="{{ old('responsible_name') }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Téléphone<input name="contact_phone" value="{{ old('contact_phone') }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Pays<input name="country" value="{{ old('country','RDC') }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Province<input name="province" value="{{ old('province') }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Territoire<input name="territory" value="{{ old('territory') }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Localité d'origine<input name="locality" value="{{ old('locality') }}" required class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium">Localité actuelle<input name="current_locality" value="{{ old('current_locality') }}" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950"></label>
            <label class="space-y-2 text-sm font-medium sm:col-span-2">Besoins déclarés<textarea name="declared_needs" rows="3" class="mt-1 block w-full rounded-lg border-zinc-300 dark:border-zinc-700 dark:bg-zinc-950">{{ old('declared_needs') }}</textarea></label>
            <div class="flex items-end gap-3 sm:col-span-2"><a href="{{ route('household.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold dark:border-zinc-700">Annuler</a><button class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white">Enregistrer le ménage</button></div>
        </form>
    </div>
</x-layouts::app>
