<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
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
        $reports = Report::query()
            ->with(['campaign:id,title', 'uploader:id,name'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact('reports'));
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
