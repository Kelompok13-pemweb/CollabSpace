<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminReportController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        abort_if($type !== null && ! in_array($type, ['lpj', 'pop'], true), 404);
        $period = $request->query('period', 'all');
        abort_unless(in_array($period, ['all', 'weekly', 'monthly', 'yearly'], true), 404);
        $reports = Report::query()
            ->with(['campaign:id,title', 'uploader:id,name'])
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($period !== 'all', fn ($query) => $query->where('created_at', '>=', match ($period) {
                'weekly' => now()->subDays(6)->startOfDay(),
                'monthly' => now()->subDays(29)->startOfDay(),
                'yearly' => now()->subMonthsNoOverflow(11)->startOfMonth(),
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact('reports', 'type', 'period'));
    }

    public function download(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);
        $audit->record('report.downloaded_by_admin', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->download($report->file_path, $report->original_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function preview(Request $request, Report $report, AuditLogService $audit): StreamedResponse
    {
        abort_unless($report->isPdf(), 415);
        abort_unless(Storage::disk($report->disk)->exists($report->file_path), 404);
        $audit->record('report.previewed_by_admin', $report, [], ['file_path' => $report->file_path], $request);

        return Storage::disk($report->disk)->response($report->file_path, $report->original_name, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; frame-ancestors 'self'; sandbox",
        ], 'inline');
    }
}
