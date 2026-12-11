<x-layouts::app :title="__('Rapports')">
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm text-blue-700">Analytique</p><h1 class="mt-1 text-2xl font-semibold">Rapports</h1></div><a href="{{ route('reports.export', request()->query()) }}" class="rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold dark:border-zinc-700">Exporter le périmètre CSV</a></div>
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach(['Ménages'=>$summary['households'],'Personnes'=>$summary['beneficiaries'],'Personnes vérifiées'=>$summary['verified_beneficiaries'],'Signalements'=>$summary['reports'],'Interventions terminées'=>$summary['completed_interventions'],'Personnes assistées'=>$summary['people_assisted']] as $label=>$value)
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900"><p class="text-sm text-zinc-500">{{ $label }}</p><p class="mt-2 text-3xl font-semibold text-blue-700">{{ number_format($value) }}</p></div>
            @endforeach
        </div>
        <form method="GET" class="grid gap-3 rounded-xl border border-zinc-200 bg-white p-4 sm:grid-cols-4 dark:border-zinc-700 dark:bg-zinc-900">
            <input type="date" name="from" value="{{ request('from') }}" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <input type="date" name="to" value="{{ request('to') }}" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <input name="category" value="{{ request('category') }}" placeholder="Catégorie" class="rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <button class="rounded-lg border border-zinc-300 px-4 text-sm font-semibold dark:border-zinc-700">Filtrer</button>
        </form>
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700"><thead class="bg-zinc-50 dark:bg-zinc-950"><tr><th class="px-5 py-3 text-left">Référence</th><th class="px-5 py-3 text-left">Catégorie</th><th class="px-5 py-3 text-left">Priorité</th><th class="px-5 py-3 text-left">Statut</th><th class="px-5 py-3 text-left">Date</th></tr></thead><tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($reports as $report)<tr><td class="px-5 py-4">#{{ $report->id }}</td><td class="px-5 py-4">{{ $report->category }}</td><td class="px-5 py-4">{{ $report->priority }}</td><td class="px-5 py-4">{{ $report->status }}</td><td class="px-5 py-4 text-zinc-500">{{ $report->reported_at->format('d/m/Y') }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-10 text-center text-zinc-500">Aucun signalement dans ce périmètre.</td></tr>@endforelse
            </tbody></table>
        </div>{{ $reports->links() }}
    </div>
</x-layouts::app>
