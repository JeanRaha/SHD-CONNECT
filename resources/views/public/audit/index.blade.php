<x-layouts::app :title="__('Journal d’audit')">
    <div class="space-y-6">
        <div><p class="text-sm text-blue-700">Gouvernance</p><h1 class="mt-1 text-2xl font-semibold">Journal d’audit</h1></div>
        <form method="GET" class="flex gap-3 rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
            <input name="action" value="{{ request('action') }}" placeholder="Filtrer une action" class="flex-1 rounded-lg border-zinc-300 text-sm dark:border-zinc-700 dark:bg-zinc-950">
            <button class="rounded-lg border border-zinc-300 px-4 text-sm font-semibold dark:border-zinc-700">Filtrer</button>
        </form>
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-950"><tr><th class="px-5 py-3 text-left">Date</th><th class="px-5 py-3 text-left">Utilisateur</th><th class="px-5 py-3 text-left">Action</th><th class="px-5 py-3 text-left">Ressource</th><th class="px-5 py-3 text-left">Contexte</th></tr></thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse($logs as $log)
                    <tr><td class="px-5 py-4 text-zinc-500">{{ $log->created_at->format('d/m/Y H:i') }}</td><td class="px-5 py-4">{{ $log->user?->name ?? 'Système' }}</td><td class="px-5 py-4 font-medium">{{ $log->action }}</td><td class="px-5 py-4">{{ class_basename($log->resource_type) }} #{{ $log->resource_id ?? '-' }}</td><td class="max-w-md px-5 py-4 text-xs text-zinc-500">{{ $log->context ? json_encode($log->context, JSON_UNESCAPED_UNICODE) : '-' }}</td></tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-zinc-500">Aucun événement d’audit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</x-layouts::app>
