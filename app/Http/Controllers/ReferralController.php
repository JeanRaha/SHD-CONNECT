<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use App\Models\Organization;
use App\Models\Referral;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isOperationalStaff(), 403);

        $referrals = Referral::query()
            ->with(['fromOrganization', 'toOrganization'])
            ->latest()
            ->paginate(20);
        $organizations = Organization::where('status', 'verified')->orderBy('name')->get();
        $reports = EmergencyReport::latest()->limit(100)->get();

        return view('public.referrals.index', compact('referrals', 'organizations', 'reports'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isOperationalStaff(), 403);
        $validated = $request->validate([
            'emergency_report_id' => ['nullable', 'integer', 'exists:emergency_reports,id'],
            'household_id' => ['nullable', 'integer', 'exists:households,id'],
            'beneficiary_id' => ['nullable', 'integer', 'exists:beneficiaries,id'],
            'from_organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'to_organization_id' => ['required', 'integer', 'exists:organizations,id', 'different:from_organization_id'],
            'purpose' => ['required', 'string', 'max:150'],
            'minimal_information' => ['required', 'string', 'max:3000'],
        ]);

        $referral = Referral::create([
            ...$validated,
            'created_by' => $request->user()->id,
            'status' => 'proposed',
        ]);

        app(AuditLogger::class)->record(
            $request,
            'referral.created',
            Referral::class,
            $referral->id,
            ['from' => $validated['from_organization_id'], 'to' => $validated['to_organization_id']],
        );

        return back()->with('success', 'Orientation proposée. Aucun partage automatique.');
    }

    public function update(Request $request, Referral $referral)
    {
        abort_unless($request->user()->hasRole(['coordinator', 'organization_admin', 'supervisor', 'system_admin']), 403);
        $validated = $request->validate([
            'status' => ['required', Rule::in(['proposed', 'accepted', 'transmitted', 'received', 'completed', 'declined'])],
            'response' => ['nullable', 'string', 'max:3000'],
        ]);

        $updates = $validated;
        if ($validated['status'] === 'transmitted') {
            $updates['transmitted_at'] = now();
        }
        if ($validated['status'] === 'completed') {
            $updates['completed_at'] = now();
        }
        $referral->update($updates);

        app(AuditLogger::class)->record(
            $request,
            'referral.status_changed',
            Referral::class,
            $referral->id,
            ['status' => $validated['status']],
        );

        return back()->with('success', 'Orientation mise à jour.');
    }
}
