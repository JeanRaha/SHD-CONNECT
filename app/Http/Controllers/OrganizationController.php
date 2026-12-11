<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole(['organization_admin', 'system_admin', 'supervisor']), 403);

        $organizations = Organization::query()
            ->withCount('memberships')
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search')->toString().'%'))
            ->latest()
            ->paginate(20);

        return view('public.organizations.index', compact('organizations'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole(['organization_admin', 'system_admin']), 403);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['humanitarian', 'government', 'health', 'social', 'partner'])],
            'country' => ['required', 'string', 'max:120'],
        ]);

        $slug = Str::slug($validated['name']);
        $base = $slug;
        $counter = 1;
        while (Organization::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        $organization = Organization::create([
            ...$validated,
            'slug' => $slug,
            'code' => 'ORG-'.$request->user()->id.'-'.strtoupper(Str::random(6)),
            'status' => 'pending',
        ]);

        OrganizationMembership::create([
            'organization_id' => $organization->id,
            'user_id' => $request->user()->id,
            'role' => 'organization_admin',
            'status' => 'active',
            'joined_at' => now(),
        ]);

        app(AuditLogger::class)->record(
            $request,
            'organization.created',
            Organization::class,
            $organization->id,
            ['name' => $organization->name],
        );

        return back()->with('success', 'Organisation créée, en attente de vérification.');
    }

    public function invite(Request $request, Organization $organization)
    {
        abort_unless($request->user()->hasRole(['organization_admin', 'system_admin']), 403);
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'role' => ['required', Rule::in(['organization_admin', 'coordinator', 'field_agent', 'analyst', 'auditor'])],
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();
        OrganizationMembership::updateOrCreate(
            ['organization_id' => $organization->id, 'user_id' => $user->id],
            ['role' => $validated['role'], 'status' => 'active', 'joined_at' => now()],
        );

        app(AuditLogger::class)->record(
            $request,
            'organization.member_added',
            Organization::class,
            $organization->id,
            ['member_id' => $user->id, 'role' => $validated['role']],
        );

        return back()->with('success', 'Membre ajouté à l’organisation.');
    }
}
