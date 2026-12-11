<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use App\Models\Intervention;
use App\Models\StatusHistory;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InterventionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $interventions = Intervention::query()
            ->with(['emergencyReport', 'assignedAgent'])
            ->when(! $request->user()->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin']), fn ($query) => $query->where('assigned_to', $request->user()->id))
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $reports = EmergencyReport::whereIn('status', ['submitted', 'under_review', 'accepted', 'assigned', 'in_progress'])->latest()->get();
        $agents = User::where('role', 'field_agent')->orderBy('name')->get();

        return view('public.intervention.index', compact('interventions', 'reports', 'agents'));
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
        $this->authorize('create', Intervention::class);
        $validated = $request->validate([
            'emergency_report_id' => ['required', 'integer', 'exists:emergency_reports,id'],
            'assigned_to' => ['required', 'integer', 'exists:users,id'],
            'type' => ['required', Rule::in(['distribution', 'medical', 'shelter', 'transport', 'protection', 'assessment', 'other'])],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
        ]);
        $agent = User::findOrFail($validated['assigned_to']);
        abort_unless($agent->role === 'field_agent', 422, 'La personne affectée doit être un agent de terrain.');

        $intervention = Intervention::create([
            ...$validated,
            'reference' => 'SHD-I-'.strtoupper(bin2hex(random_bytes(5))),
            'status' => 'pending',
            'people_assisted' => 0,
        ]);
        EmergencyReport::findOrFail($validated['emergency_report_id'])->update(['status' => 'in_progress']);
        app(AuditLogger::class)->record(
            $request,
            'intervention.created',
            Intervention::class,
            $intervention->id,
            ['assigned_to' => $agent->id],
        );

        return redirect()->route('intervention.index')->with('success', 'Intervention créée et agent affecté.');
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
    public function update(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);
        $validated = $request->validate([
            'status' => ['required', Rule::in(Intervention::STATUSES)],
            'resources_provided' => ['nullable', 'string', 'max:3000'],
            'people_assisted' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'outcome' => ['nullable', 'string', 'max:3000'],
        ]);
        if ($intervention->status === 'completed') {
            abort(422, 'Une intervention terminée ne peut pas être modifiée arbitrairement.');
        }
        if ($validated['status'] === 'completed' && ! $request->user()->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin'])) {
            abort(403, 'Seul un coordinateur habilité peut clôturer une intervention.');
        }
        $allowed = [
            'pending' => ['assigned', 'in_progress', 'cancelled', 'failed'],
            'assigned' => ['in_progress', 'cancelled', 'failed'],
            'in_progress' => ['completed', 'cancelled', 'failed'],
            'cancelled' => [],
            'failed' => [],
        ];
        if (! in_array($validated['status'], $allowed[$intervention->status] ?? [], true)) {
            abort(422, 'Transition de statut d’intervention non autorisée.');
        }
        $validated['people_assisted'] = $validated['people_assisted'] ?? $intervention->people_assisted;
        if ($validated['status'] === 'in_progress' && ! $intervention->started_at) {
            $validated['started_at'] = now();
        }
        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = now();
            $intervention->emergencyReport()->update(['status' => 'resolved']);
        }
        $intervention->update($validated);
        StatusHistory::create([
            'subject_type' => Intervention::class,
            'subject_id' => $intervention->id,
            'changed_by' => $request->user()->id,
            'from_status' => $intervention->getOriginal('status'),
            'to_status' => $validated['status'],
        ]);
        app(AuditLogger::class)->record(
            $request,
            'intervention.status_changed',
            Intervention::class,
            $intervention->id,
            ['status' => $validated['status'], 'people_assisted' => $validated['people_assisted']],
        );

        return back()->with('success', 'Intervention mise à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
