<?php

namespace App\Http\Controllers;

use App\Models\Displacement;
use App\Models\Household;
use Illuminate\Http\Request;

class DisplacementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $displacements = Displacement::query()
            ->with('household')
            ->when(! $request->user()->isOperationalStaff(), function ($query) use ($request) {
                $query->where('reported_by', $request->user()->id)
                    ->orWhereHas('household', fn ($household) => $household->where('created_by', $request->user()->id));
            })
            ->latest('displacement_date')
            ->paginate(15)
            ->withQueryString();
        $households = Household::query()
            ->when(! $request->user()->isOperationalStaff(), fn ($query) => $query->where('created_by', $request->user()->id))
            ->latest()
            ->get();

        return view('public.displacement.index', compact('displacements', 'households'));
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
            'household_id' => ['required', 'integer', 'exists:households,id'],
            'origin_province' => ['nullable', 'string', 'max:120'],
            'origin_territory' => ['nullable', 'string', 'max:120'],
            'origin_locality' => ['required', 'string', 'max:150'],
            'destination_province' => ['required', 'string', 'max:120'],
            'destination_territory' => ['nullable', 'string', 'max:120'],
            'destination_locality' => ['required', 'string', 'max:150'],
            'displacement_date' => ['required', 'date', 'before_or_equal:today'],
            'people_affected' => ['required', 'integer', 'min:1', 'max:65535'],
            'priority_needs' => ['nullable', 'string', 'max:2000'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        $household = Household::findOrFail($validated['household_id']);
        $this->authorize('view', $household);

        $displacement = Displacement::create([
            ...$validated,
            'status' => 'displaced',
            'reported_by' => $request->user()->id,
        ]);
        $household->update([
            'current_province' => $validated['destination_province'],
            'current_territory' => $validated['destination_territory'] ?? null,
            'current_locality' => $validated['destination_locality'],
            'location_updated_at' => now(),
        ]);

        return redirect()->route('displacement.index')->with('success', 'Déplacement enregistré et localisation actuelle mise à jour.');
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
