<?php

namespace App\Http\Controllers;

use App\Models\FastId;
use App\Models\Household;
use App\Services\AuditLogger;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HouseholdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $households = Household::query()
            ->withCount('beneficiaries')
            ->when(! $request->user()->isOperationalStaff(), function ($query) use ($request) {
                $query->where('created_by', $request->user()->id)
                    ->orWhereHas('beneficiaries', fn ($member) => $member->where('user_id', $request->user()->id));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($inner) use ($search) {
                    $inner->where('reference', 'like', "%{$search}%")
                        ->orWhere('responsible_name', 'like', "%{$search}%")
                        ->orWhere('locality', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('province'), fn ($query) => $query->where('province', $request->province))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('public.household.index', compact('households'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Household::class);

        return view('public.household.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Household::class);
        $validated = $request->validate([
            'responsible_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:120'],
            'province' => ['required', 'string', 'max:120'],
            'territory' => ['nullable', 'string', 'max:120'],
            'locality' => ['required', 'string', 'max:150'],
            'current_locality' => ['nullable', 'string', 'max:150'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'declared_needs' => ['nullable', 'string', 'max:3000'],
        ]);

        $household = DB::transaction(function () use ($validated, $request) {
            $year = now()->year;
            do {
                $next = (Household::whereYear('created_at', $year)->max('id') ?? 0) + 1;
                $reference = 'SHD-'.$year.'-'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
            } while (Household::where('reference', $reference)->exists());

            return Household::create([
                ...$validated,
                'reference' => $reference,
                'registration_method' => $request->user()->hasRole('field_agent') ? 'field_agent' : 'self',
                'location_source' => isset($validated['latitude']) ? 'manual' : null,
                'location_updated_at' => isset($validated['latitude']) ? now() : null,
                'status' => $validated['status'] ?? 'active',
                'verification_status' => 'declared',
                'declared_needs' => $validated['declared_needs'] ?? null,
                'created_by' => $request->user()->id,
            ]);
        });

        app(AuditLogger::class)->record(
            $request,
            'household.created',
            Household::class,
            $household->id,
            ['reference' => $household->reference],
        );

        return redirect()->route('household.show', $household)->with('success', 'Ménage enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Household $household)
    {
        $this->authorize('view', $household);
        $household->load(['beneficiaries', 'displacements' => fn ($query) => $query->latest()->limit(10), 'emergencyReports' => fn ($query) => $query->latest()->limit(10)]);

        return view('public.household.show', compact('household'));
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
    public function update(Request $request, Household $household)
    {
        $this->authorize('update', $household);
        $validated = $request->validate([
            'responsible_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'province' => ['required', 'string', 'max:120'],
            'territory' => ['nullable', 'string', 'max:120'],
            'locality' => ['required', 'string', 'max:150'],
            'current_locality' => ['nullable', 'string', 'max:150'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'declared_needs' => ['nullable', 'string', 'max:3000'],
        ]);
        $oldStatus = $household->verification_status;
        $household->update($validated);
        app(AuditLogger::class)->record(
            $request,
            'household.updated',
            Household::class,
            $household->id,
            ['verification_status_changed' => $oldStatus !== $household->verification_status],
        );

        return back()->with('success', 'Ménage mis à jour.');
    }

    public function verify(Request $request, Household $household)
    {
        abort_unless($request->user()->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin']), 403);
        $validated = $request->validate([
            'verification_status' => ['required', Rule::in(['declared', 'pending_verification', 'verified', 'needs_review'])],
        ]);

        $household->update([
            'verification_status' => $validated['verification_status'],
            'verified_at' => $validated['verification_status'] === 'verified' ? now() : null,
            'verified_by' => $validated['verification_status'] === 'verified' ? $request->user()->id : null,
        ]);

        app(AuditLogger::class)->record(
            $request,
            'household.verification_changed',
            Household::class,
            $household->id,
            ['verification_status' => $household->verification_status],
        );

        return back()->with('success', 'Statut de vérification mis à jour.');
    }

    public function generateFastId(Request $request, Household $household)
    {
        $this->authorize('view', $household);

        FastId::where([
            'subject_type' => Household::class,
            'subject_id' => $household->id,
            'status' => 'active',
        ])->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoked_by' => $request->user()->id,
        ]);

        $token = Str::upper(Str::random(24));
        FastId::create([
            'subject_type' => Household::class,
            'subject_id' => $household->id,
            'token_hash' => hash('sha256', $token),
            'reference' => $household->reference,
            'status' => 'active',
            'created_by' => $request->user()->id,
        ]);

        app(AuditLogger::class)->record(
            $request,
            'fast_id.generated',
            Household::class,
            $household->id,
            ['reference' => $household->reference],
        );

        return back()->with('fast_id_token', $token)
            ->with('success', 'Fast ID généré. Conservez ce jeton : il ne sera plus affiché.');
    }

    public function fastIdQr(Request $request, Household $household)
    {
        $this->authorize('view', $household);
        $token = $request->session()->pull('fast_id_token');
        abort_unless($token, 404, 'Générez ou affichez le Fast ID avant le QR.');

        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel' => QRCode::ECC_L,
            'addQuietzone' => true,
        ]);
        $svg = (new QRCode($options))->render($token);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }

    public function lookupFastId(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string', 'min:16', 'max:128'],
        ]);

        $fastId = FastId::where([
            'token_hash' => hash('sha256', strtoupper(trim($request->string('token')->toString()))),
            'status' => 'active',
        ])->first();

        if (! $fastId || $fastId->subject_type !== Household::class) {
            return back()->withErrors(['token' => 'Fast ID invalide ou révoqué.']);
        }

        $household = Household::find($fastId->subject_id);
        if (! $household) {
            return back()->withErrors(['token' => 'Dossier introuvable.']);
        }

        $this->authorize('view', $household);
        app(AuditLogger::class)->record(
            $request,
            'fast_id.lookup',
            Household::class,
            $household->id,
            ['reference' => $household->reference],
        );

        return redirect()->route('household.show', $household);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
