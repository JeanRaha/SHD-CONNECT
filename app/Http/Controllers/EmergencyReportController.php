<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use App\Models\Household;
use App\Models\StatusHistory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmergencyReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reports = EmergencyReport::query()
            ->with(['household', 'beneficiary'])
            ->when(! $request->user()->isOperationalStaff(), function ($query) use ($request) {
                $query->where('reported_by', $request->user()->id)
                    ->orWhereHas('household', fn ($household) => $household->where('created_by', $request->user()->id));
            })
            ->when($request->filled('priority'), fn ($query) => $query->where('priority', $request->priority))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest('reported_at')
            ->paginate(15)
            ->withQueryString();
        $households = Household::query()
            ->when(! $request->user()->isOperationalStaff(), fn ($query) => $query->where('created_by', $request->user()->id))
            ->with('beneficiaries')
            ->latest()
            ->get();

        return view('public.emergencyreport.index', compact('reports', 'households'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'household_id' => ['nullable', 'integer', 'exists:households,id'],
            'beneficiary_id' => ['nullable', 'integer', 'exists:beneficiaries,id'],
            'category' => ['required', Rule::in(['food', 'health', 'shelter', 'water', 'protection', 'education', 'other'])],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'province' => ['nullable', 'string', 'max:120'],
            'territory' => ['nullable', 'string', 'max:120'],
            'locality' => ['nullable', 'string', 'max:150'],
            'location_shared' => ['nullable', 'boolean'],
        ]);

        if ($validated['household_id'] ?? null) {
            $household = Household::findOrFail($validated['household_id']);
            $this->authorize('view', $household);
        }

        $report = EmergencyReport::create([
            ...$validated,
            'reference' => 'SHD-R-'.strtoupper(bin2hex(random_bytes(5))),
            'status' => 'submitted',
            'reported_by' => $request->user()->id,
            'location_source' => $request->boolean('location_shared') ? 'voluntary' : null,
            'location_shared_at' => $request->boolean('location_shared') ? now() : null,
            'reported_at' => now(),
        ]);
        app(AuditLogger::class)->record(
            $request,
            'emergency_report.created',
            EmergencyReport::class,
            $report->id,
            ['priority' => $report->priority, 'category' => $report->category],
        );

        return redirect()->route('emergencyreport.index')->with('success', 'Signalement créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmergencyReport $emergencyReport)
    {
        $this->authorize('update', $emergencyReport);
        $validated = $request->validate([
            'status' => ['required', Rule::in(EmergencyReport::STATUSES)],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
        ]);
        if (in_array($emergencyReport->status, ['resolved', 'cancelled', 'rejected'], true)) {
            abort(422, 'Un signalement clôturé ne peut pas être rouvert arbitrairement.');
        }
        $allowed = [
            'submitted' => ['under_review', 'accepted', 'rejected', 'cancelled'],
            'under_review' => ['accepted', 'rejected', 'cancelled'],
            'accepted' => ['assigned', 'in_progress', 'rejected', 'cancelled'],
            'assigned' => ['in_progress', 'resolved', 'cancelled'],
            'in_progress' => ['resolved', 'cancelled'],
        ];
        if (! in_array($validated['status'], $allowed[$emergencyReport->status] ?? [], true)) {
            abort(422, 'Transition de statut du signalement non autorisée.');
        }
        $emergencyReport->update($validated);
        StatusHistory::create([
            'subject_type' => EmergencyReport::class,
            'subject_id' => $emergencyReport->id,
            'changed_by' => $request->user()->id,
            'from_status' => $emergencyReport->getOriginal('status'),
            'to_status' => $validated['status'],
        ]);
        app(AuditLogger::class)->record(
            $request,
            'emergency_report.status_changed',
            EmergencyReport::class,
            $emergencyReport->id,
            ['status' => $validated['status'], 'priority' => $validated['priority']],
        );

        return back()->with('success', 'Signalement mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
