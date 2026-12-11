<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->hasRole(['auditor', 'supervisor', 'system_admin']), 403);

        $logs = AuditLog::query()
            ->with('user')
            ->when($request->filled('action'), fn ($query) => $query->where('action', 'like', '%'.$request->string('action')->toString().'%'))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('public.audit.index', compact('logs'));
    }
}
