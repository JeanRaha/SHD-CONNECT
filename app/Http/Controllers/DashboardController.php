<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Displacement;
use App\Models\EmergencyReport;
use App\Models\Household;
use App\Models\Intervention;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $ownHouseholds = fn () => Household::query()->where('created_by', $user->id)
            ->orWhereHas('beneficiaries', fn ($beneficiary) => $beneficiary->where('user_id', $user->id));

        $stats = [
            'households' => $user->isOperationalStaff() ? Household::count() : $ownHouseholds()->count(),
            'beneficiaries' => $user->isOperationalStaff()
                ? Beneficiary::count()
                : Beneficiary::whereHas('household', fn ($household) => $household->where('created_by', $user->id))->orWhere('user_id', $user->id)->count(),
            'verified_beneficiaries' => $user->isOperationalStaff()
                ? Beneficiary::where('verification_status', 'verified')->count()
                : Beneficiary::where('verification_status', 'verified')->where(fn ($query) => $query->where('user_id', $user->id)->orWhereHas('household', fn ($household) => $household->where('created_by', $user->id)))->count(),
            'displaced_people' => $user->isOperationalStaff()
                ? (int) Displacement::sum('people_affected')
                : (int) Displacement::where('reported_by', $user->id)->sum('people_affected'),
            'reports' => $user->isOperationalStaff() ? EmergencyReport::count() : EmergencyReport::where('reported_by', $user->id)->count(),
            'urgent_reports' => $user->isOperationalStaff()
                ? EmergencyReport::whereIn('priority', ['high', 'critical'])->whereNotIn('status', ['resolved', 'closed'])->count()
                : EmergencyReport::where('reported_by', $user->id)->whereIn('priority', ['high', 'critical'])->whereNotIn('status', ['resolved', 'closed'])->count(),
            'pending_reports' => $user->isOperationalStaff()
                ? EmergencyReport::where('status', 'submitted')->count()
                : EmergencyReport::where('reported_by', $user->id)->where('status', 'submitted')->count(),
            'active_interventions' => $user->isOperationalStaff()
                ? Intervention::whereIn('status', ['pending', 'in_progress'])->count()
                : Intervention::where('assigned_to', $user->id)->whereIn('status', ['pending', 'in_progress'])->count(),
            'completed_interventions' => $user->isOperationalStaff()
                ? Intervention::where('status', 'completed')->count()
                : Intervention::where('assigned_to', $user->id)->where('status', 'completed')->count(),
            'people_assisted' => $user->isOperationalStaff()
                ? (int) Intervention::where('status', 'completed')->sum('people_assisted')
                : (int) Intervention::where('assigned_to', $user->id)->where('status', 'completed')->sum('people_assisted'),
        ];

        $reportCategories = $user->isOperationalStaff()
            ? EmergencyReport::select('category', DB::raw('count(*) as total'))->groupBy('category')->orderByDesc('total')->get()
            : EmergencyReport::where('reported_by', $user->id)->select('category', DB::raw('count(*) as total'))->groupBy('category')->orderByDesc('total')->get();

        $recentReports = $user->isOperationalStaff()
            ? EmergencyReport::with('household')->latest('reported_at')->limit(6)->get()
            : EmergencyReport::where('reported_by', $user->id)->with('household')->latest('reported_at')->limit(6)->get();

        $trend = collect(range(6, 0))->map(function (int $monthsAgo) use ($user) {
            $date = now()->subMonths($monthsAgo);
            $query = EmergencyReport::whereYear('reported_at', $date->year)->whereMonth('reported_at', $date->month);
            if (! $user->isOperationalStaff()) {
                $query->where('reported_by', $user->id);
            }

            return ['label' => $date->translatedFormat('M'), 'total' => $query->count()];
        });

        return view('dashboard', compact('stats', 'reportCategories', 'recentReports', 'trend'));
    }
}
