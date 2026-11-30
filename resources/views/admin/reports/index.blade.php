@extends('layouts.app')

@section('title', 'Dokumen LPJ/PoP')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <div><p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Moderasi Dokumen</p><h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Dokumen LPJ & PoP</h1><p class="mt-1 text-sm text-slate-500">Daftar dokumen laporan yang diunggah oleh Ormawa.</p></div>
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800"><thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60"><tr><th class="px-4 py-3">Dokumen</th><th class="px-4 py-3">Campaign</th><th class="px-4 py-3">Ormawa</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3 text-center">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
    @forelse ($reports as $report)
    <tr><td class="px-4 py-3"><div class="font-semibold text-slate-900 dark:text-white">{{ $report->title }}</div><div class="text-xs text-slate-500">{{ $report->original_name }}</div></td><td class="px-4 py-3">{{ $report->campaign->title }}</td><td class="px-4 py-3">{{ $report->uploader->name }}</td><td class="px-4 py-3">{{ strtoupper($report->type) }} · {{ $report->category }}</td><td class="px-4 py-3 text-xs text-slate-500">{{ $report->created_at->format('d/m/Y H:i') }}</td><td class="px-4 py-3 text-center"><div class="flex justify-center gap-2">@if ($report->isPdf())<a target="_blank" rel="noopener" href="{{ route('admin.reports.preview', $report) }}" aria-label="Pratinjau laporan" title="Pratinjau" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50"><x-ui-icon name="preview" class="h-4 w-4" /></a>@endif<a href="{{ route('admin.reports.download', $report) }}" aria-label="Unduh laporan" title="Unduh" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white hover:bg-indigo-700"><x-ui-icon name="download" class="h-4 w-4" /></a></div></td></tr>
    @empty
    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada laporan yang diunggah.</td></tr>
    @endforelse
    </tbody></table></div><div class="p-4">{{ $reports->links() }}</div></div>
</div>
@endsection
