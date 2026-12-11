<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use App\Models\Intervention;
use App\Models\Household;
use App\Models\Beneficiary;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole(['coordinator', 'analyst', 'auditor', 'supervisor', 'organization_admin', 'system_admin']), 403);

        $from = $request->date('from');
        $to = $request->date('to');

        $reports = EmergencyReport::query()
            ->when($from, fn ($query) => $query->whereDate('reported_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('reported_at', '<=', $to))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->latest('reported_at')
            ->paginate(20)
            ->withQueryString();

        $summary = [
            'households' => Household::count(),
            'beneficiaries' => Beneficiary::count(),
            'verified_beneficiaries' => Beneficiary::where('verification_status', 'verified')->count(),
            'reports' => $reports->total(),
            'completed_interventions' => Intervention::where('status', 'completed')->count(),
            'people_assisted' => (int) Intervention::where('status', 'completed')->sum('people_assisted'),
        ];

        return view('public.reports.index', compact('reports', 'summary'));
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()->hasRole(['analyst', 'auditor', 'supervisor', 'organization_admin', 'system_admin']), 403);

        app(AuditLogger::class)->record(
            $request,
            'report.export',
            'EmergencyReport',
            null,
            ['format' => 'csv'],
        );

        $filename = 'shd-report-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        return response()->streamDownload(function () use ($request) {
            $output = fopen('php://output', 'w');
            fputs($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Catégorie', 'Priorité', 'Statut', 'Date']);

            EmergencyReport::query()
                ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
                ->when($request->date('from'), fn ($query, $from) => $query->whereDate('reported_at', '>=', $from))
                ->when($request->date('to'), fn ($query, $to) => $query->whereDate('reported_at', '<=', $to))
                ->chunk(500, function ($reports) use ($output) {
                    foreach ($reports as $report) {
                        fputcsv($output, [$report->id, $report->category, $report->priority, $report->status, $report->reported_at?->toDateString()]);
                    }
                });
            fclose($output);
        }, $filename, $headers);
    }
}
