<?php

namespace App\Http\Controllers;

use App\Models\ResourceCategory;
use App\Models\ResourceMovement;
use App\Models\ResourceStock;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ResourceController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isOperationalStaff(), 403);
        $stocks = ResourceStock::with(['category', 'movements'])->latest()->paginate(20);
        $movements = ResourceMovement::with('stock.category')->latest()->limit(20)->get();

        return view('public.resources.index', compact('stocks', 'movements'));
    }

    public function storeCategory(Request $request)
    {
        abort_unless($request->user()->hasRole(['organization_admin', 'coordinator', 'supervisor', 'system_admin']), 403);
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:150'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
        ]);

        $category = ResourceCategory::firstOrCreate(
            ['organization_id' => $validated['organization_id'], 'name' => $validated['name']],
            ['unit' => $validated['unit']],
        );
        ResourceStock::firstOrCreate(
            ['organization_id' => $validated['organization_id'], 'resource_category_id' => $category->id, 'location' => $validated['location'] ?? null],
            ['quantity' => $validated['quantity'] ?? 0],
        );

        app(AuditLogger::class)->record($request, 'resource_category.created', ResourceCategory::class, $category->id, ['name' => $category->name]);

        return back()->with('success', 'Ressource et stock enregistrés.');
    }

    public function movement(Request $request)
    {
        abort_unless($request->user()->isOperationalStaff(), 403);
        $validated = $request->validate([
            'resource_stock_id' => ['required', 'integer', 'exists:resource_stocks,id'],
            'intervention_id' => ['nullable', 'integer', 'exists:interventions,id'],
            'type' => ['required', Rule::in(['entry', 'exit', 'transfer', 'distribution'])],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $stock = ResourceStock::lockForUpdate()->findOrFail($validated['resource_stock_id']);
            $quantity = (float) $validated['quantity'];
            if (in_array($validated['type'], ['exit', 'transfer', 'distribution'], true) && $stock->quantity < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock insuffisant pour cette sortie.',
                ]);
            }

            $stock->quantity = in_array($validated['type'], ['entry'], true)
                ? $stock->quantity + $quantity
                : $stock->quantity - $quantity;
            $stock->save();

            $movement = ResourceMovement::create([
                ...$validated,
                'organization_id' => $stock->organization_id,
                'recorded_by' => $request->user()->id,
            ]);

            app(AuditLogger::class)->record($request, 'resource_movement.created', ResourceMovement::class, $movement->id, [
                'type' => $movement->type,
                'quantity' => $movement->quantity,
            ]);
        });

        return back()->with('success', 'Mouvement enregistré et stock rapproché.');
    }
}
