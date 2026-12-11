<x-layouts::app :title="__('SHD-CONNECT')">
    <div class="space-y-6">
        <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800 dark:border-amber-800 dark:bg-amber-950 dark:text-amber-200">
            Données de démonstration — toutes les identités et situations affichées sont fictives.
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-700 dark:text-blue-400">SHD CONNECT</p>
                <h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">Tableau de bord</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(auth()->user()->hasRole(['population','field_agent','organization_admin','system_admin']))
                    <a href="{{ route('household.create') }}" class="rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">Nouveau ménage</a>
                @endif
                <a href="{{ route('emergencyreport.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2.5 text-sm font-semibold text-zinc-800 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">Signaler un besoin</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach([
                ['Ménages', $stats['households'], 'text-blue-700', 'bg-blue-50'],
                ['Bénéficiaires', $stats['beneficiaries'], 'text-cyan-700', 'bg-cyan-50'],
                ['Bénéficiaires vérifiés', $stats['verified_beneficiaries'], 'text-emerald-700', 'bg-emerald-50'],
                ['Personnes déplacées', $stats['displaced_people'], 'text-violet-700', 'bg-violet-50'],
                ['Signalements', $stats['reports'], 'text-zinc-700', 'bg-zinc-100'],
                ['Urgences', $stats['urgent_reports'], 'text-red-700', 'bg-red-50'],
                ['En attente', $stats['pending_reports'], 'text-orange-700', 'bg-orange-50'],
                ['Interventions actives', $stats['active_interventions'], 'text-blue-700', 'bg-blue-50'],
                ['Personnes assistées', $stats['people_assisted'], 'text-emerald-700', 'bg-emerald-50'],
            ] as $card)
                <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $card[0] }}</p>
                    <p class="mt-3 text-3xl font-semibold {{ $card[2] }}">{{ number_format($card[1]) }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Tendance des signalements</h2>
                <div class="mt-6 flex h-56 items-end gap-3">
                    @php($max = max(1, $trend->max('total')))
                    @foreach($trend as $point)
                        <div class="flex flex-1 flex-col items-center gap-2">
                            <span class="text-xs font-semibold text-zinc-600 dark:text-zinc-300">{{ $point['total'] }}</span>
                            <div class="w-full rounded-t-md bg-blue-600" style="height: {{ max(8, ($point['total'] / $max) * 160) }}px"></div>
                            <span class="text-xs text-zinc-500">{{ $point['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Besoin par catégorie</h2>
                <div class="mt-5 space-y-4">
                    @forelse($reportCategories as $category)
                        <div>
                            <div class="flex justify-between text-sm"><span class="capitalize text-zinc-600 dark:text-zinc-300">{{ str_replace('_',' ', $category->category) }}</span><span class="font-semibold">{{ $category->total }}</span></div>
                            <div class="mt-2 h-2 rounded-full bg-zinc-100 dark:bg-zinc-800"><div class="h-2 rounded-full bg-blue-600" style="width: {{ $reportCategories->max('total') ? ($category->total / $reportCategories->max('total') * 100) : 0 }}%"></div></div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">Aucune donnée disponible.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700"><h2 class="font-semibold text-zinc-950 dark:text-white">Signalements récents</h2></div>
            <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                @forelse($recentReports as $report)
                    <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-medium text-zinc-900 dark:text-zinc-100">{{ $report->title }}</p>
                            <p class="mt-1 text-sm text-zinc-500">{{ $report->household?->reference ?? 'Signalement individuel' }} · {{ $report->reported_at->diffForHumans() }}</p>
                        </div>
                        <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ in_array($report->priority,['high','critical']) ? 'bg-red-50 text-red-700' : 'bg-zinc-100 text-zinc-700' }}">{{ ucfirst($report->priority) }}</span>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-zinc-500">Aucun signalement récent.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts::app>
