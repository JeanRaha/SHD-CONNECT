<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\ConsentRecord;
use App\Models\Household;
use App\Models\NeedsAssessment;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NeedsController extends Controller
{
    public function index(Request $request)
    {
        $needs = NeedsAssessment::query()
            ->with(['household', 'beneficiary'])
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $households = Household::latest()->get(['id', 'reference', 'responsible_name']);
        $beneficiaries = Beneficiary::latest()->get(['id', 'first_name', 'last_name', 'reference']);

        return view('public.needs.index', compact('needs', 'households', 'beneficiaries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'household_id' => ['nullable', 'integer', 'exists:households,id'],
            'beneficiary_id' => ['nullable', 'integer', 'exists:beneficiaries,id'],
            'emergency_report_id' => ['nullable', 'integer', 'exists:emergency_reports,id'],
            'category' => ['required', Rule::in(NeedsAssessment::CATEGORIES)],
            'source' => ['required', Rule::in(['declared', 'evaluated', 'verified'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'details' => ['nullable', 'string', 'max:3000'],
            'status' => ['required', Rule::in(['pending', 'accepted', 'rejected', 'covered'])],
        ]);

        $need = NeedsAssessment::create([
            ...$validated,
            'assessed_by' => $request->user()->id,
            'assessed_at' => now(),
        ]);

        app(AuditLogger::class)->record(
            $request,
            'need_assessment.created',
            NeedsAssessment::class,
            $need->id,
            ['category' => $need->category, 'source' => $need->source],
        );

        return back()->with('success', 'Besoin enregistré.');
    }

    public function consent(Request $request)
    {
        $validated = $request->validate([
            'household_id' => ['nullable', 'integer', 'exists:households,id'],
            'beneficiary_id' => ['nullable', 'integer', 'exists:beneficiaries,id'],
            'purpose' => ['required', 'string', 'max:120'],
            'basis' => ['required', Rule::in(['consent', 'legitimate_mission', 'legal_obligation'])],
            'language' => ['nullable', 'string', 'max:20'],
            'information_version' => ['nullable', 'string', 'max:40'],
        ]);

        $record = ConsentRecord::create([
            ...$validated,
            'recorded_by' => $request->user()->id,
            'status' => 'given',
            'given_at' => now(),
        ]);

        app(AuditLogger::class)->record(
            $request,
            'consent.recorded',
            ConsentRecord::class,
            $record->id,
            ['purpose' => $record->purpose, 'basis' => $record->basis],
        );

        return back()->with('success', 'Information ou consentement enregistré.');
    }
}
