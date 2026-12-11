<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\FastId;
use App\Models\Household;
use App\Services\AuditLogger;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BeneficiaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $beneficiaries = Beneficiary::query()
            ->with('household')
            ->when(! $request->user()->isOperationalStaff(), function ($query) use ($request) {
                $query->where('user_id', $request->user()->id)
                    ->orWhereHas('household', fn ($household) => $household->where('created_by', $request->user()->id));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($inner) use ($search) {
                    $inner->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhereHas('household', fn ($household) => $household->where('reference', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('public.beneficiary.index', compact('beneficiaries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $this->authorize('create', Beneficiary::class);
        $households = Household::query()
            ->when(! $request->user()->isOperationalStaff(), fn ($query) => $query->where('created_by', $request->user()->id))
            ->orderBy('reference')
            ->get();

        return view('public.beneficiary.create', compact('households'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Beneficiary::class);
        $validated = $request->validate([
            'household_id' => ['required', 'integer', 'exists:households,id'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'string', 'max:30'],
            'relationship_to_head' => ['nullable', 'string', 'max:80'],
            'has_disability' => ['nullable', 'boolean'],
            'vulnerability_notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
            'consent_recorded' => ['nullable', 'boolean'],
            'approximate_age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'declared_needs' => ['nullable', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $household = Household::findOrFail($validated['household_id']);
        $this->authorize('view', $household);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('beneficiaries', 'public')
            : null;

        $beneficiary = Beneficiary::create([
            ...$validated,
            'reference' => 'SHD-B-'.strtoupper(bin2hex(random_bytes(5))),
            'photo_path' => $photoPath,
            'has_disability' => $request->boolean('has_disability'),
            'status' => $validated['status'] ?? 'active',
            'consent_recorded_at' => $request->boolean('consent_recorded') ? now() : null,
            'registered_by' => $request->user()->id,
        ]);

        app(AuditLogger::class)->record(
            $request,
            'beneficiary.created',
            Beneficiary::class,
            $beneficiary->id,
            ['reference' => $beneficiary->reference, 'household_id' => $household->id],
        );

        return redirect()->route('beneficiary.show', $beneficiary)->with('success', 'Membre enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Beneficiary $beneficiary)
    {
        $this->authorize('view', $beneficiary);
        $beneficiary->load('household');
        $possibleDuplicates = Beneficiary::query()
            ->whereKeyNot($beneficiary->id)
            ->where(function ($query) use ($beneficiary) {
                $query->where(function ($sameName) use ($beneficiary) {
                    $sameName->where('first_name', $beneficiary->first_name)
                        ->where('last_name', $beneficiary->last_name);
                });
                if ($beneficiary->date_of_birth) {
                    $query->orWhere('date_of_birth', $beneficiary->date_of_birth);
                }
            })
            ->limit(10)
            ->get();

        return view('public.beneficiary.show', compact('beneficiary', 'possibleDuplicates'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Beneficiary $beneficiary)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Beneficiary $beneficiary)
    {
        $this->authorize('update', $beneficiary);
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'string', 'max:30'],
            'relationship_to_head' => ['nullable', 'string', 'max:80'],
            'has_disability' => ['nullable', 'boolean'],
            'vulnerability_notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'approximate_age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'declared_needs' => ['nullable', 'string', 'max:3000'],
            'verification_status' => ['nullable', Rule::in(['declared', 'pending_verification', 'verified', 'needs_review'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if (($validated['verification_status'] ?? null) !== null) {
            abort_unless($request->user()->hasRole(['coordinator', 'supervisor', 'organization_admin', 'system_admin']), 403);
        }
        if (($validated['verification_status'] ?? null) === 'verified') {
            $validated['verified_at'] = now();
            $validated['verified_by'] = $request->user()->id;
        }

        if ($request->hasFile('photo')) {
            if ($beneficiary->photo_path) {
                Storage::disk('public')->delete($beneficiary->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('beneficiaries', 'public');
        }
        $validated['has_disability'] = $request->boolean('has_disability');
        $beneficiary->update($validated);
        app(AuditLogger::class)->record(
            $request,
            'beneficiary.updated',
            Beneficiary::class,
            $beneficiary->id,
            ['verification_status' => $beneficiary->verification_status],
        );

        return back()->with('success', 'Profil du bénéficiaire mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function generateFastId(Request $request, Beneficiary $beneficiary)
    {
        $this->authorize('view', $beneficiary);
        FastId::where([
            'subject_type' => Beneficiary::class,
            'subject_id' => $beneficiary->id,
            'status' => 'active',
        ])->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoked_by' => $request->user()->id,
        ]);
        $token = Str::upper(Str::random(24));
        FastId::create([
            'subject_type' => Beneficiary::class,
            'subject_id' => $beneficiary->id,
            'token_hash' => hash('sha256', $token),
            'reference' => $beneficiary->reference,
            'status' => 'active',
            'created_by' => $request->user()->id,
        ]);
        app(AuditLogger::class)->record(
            $request,
            'beneficiary.fast_id_generated',
            Beneficiary::class,
            $beneficiary->id,
            ['reference' => $beneficiary->reference],
        );

        return back()->with('fast_id_token', $token);
    }

    public function fastIdQr(Request $request, Beneficiary $beneficiary)
    {
        $this->authorize('view', $beneficiary);
        $token = $request->session()->pull('fast_id_token');
        abort_unless($token, 404, 'Générez ou affichez le Fast ID avant le QR.');

        $svg = (new QRCode(new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel' => QRCode::ECC_L,
            'addQuietzone' => true,
        ])))->render($token);

        return response($svg, 200, ['Content-Type' => 'image/svg+xml']);
    }

    public function lookupFastId(Request $request)
    {
        $request->validate(['token' => ['required', 'string', 'min:16', 'max:128']]);
        $fastId = FastId::where([
            'token_hash' => hash('sha256', strtoupper(trim($request->string('token')->toString()))),
            'status' => 'active',
        ])->first();
        if (! $fastId || $fastId->subject_type !== Beneficiary::class) {
            return back()->withErrors(['beneficiary_fast_id' => 'Fast ID invalide ou révoqué.']);
        }
        $beneficiary = Beneficiary::find($fastId->subject_id);
        if (! $beneficiary) {
            return back()->withErrors(['beneficiary_fast_id' => 'Dossier introuvable.']);
        }
        $this->authorize('view', $beneficiary);
        app(AuditLogger::class)->record(
            $request,
            'beneficiary.fast_id_lookup',
            Beneficiary::class,
            $beneficiary->id,
            ['reference' => $beneficiary->reference],
        );

        return redirect()->route('beneficiary.show', $beneficiary);
    }

    public function destroy(Beneficiary $beneficiary)
    {
        //
    }
}
