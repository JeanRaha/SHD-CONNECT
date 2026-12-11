<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MapController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->isOperationalStaff(), 403);

        $zoneCounts = EmergencyReport::query()
            ->select('province', 'territory', 'category', DB::raw('count(*) as total'))
            ->whereNotNull('province')
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->groupBy('province', 'territory', 'category')
            ->orderByDesc('total')
            ->limit(100)
            ->get();

        $categories = EmergencyReport::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('public.map.index', compact('zoneCounts', 'categories'));
    }
}
