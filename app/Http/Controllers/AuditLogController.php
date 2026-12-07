<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $actions = AuditLog::query()->whereNotNull('action')->distinct()->orderBy('action')->pluck('action');
        $logs = AuditLog::query()
            ->with('user:id,name,email')
            ->when($request->filled('action') && $actions->contains($request->query('action')), fn ($query) => $query->where('action', $request->query('action')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit-logs.index', compact('logs', 'actions'));
    }
}
