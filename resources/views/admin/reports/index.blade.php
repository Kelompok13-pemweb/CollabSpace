@extends('layouts.app')

@section('title', 'Dokumen LPJ/PoP')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <div><p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Moderasi Dokumen</p><h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Dokumen LPJ & PoP</h1><p class="mt-1 text-sm text-slate-500">Daftar dokumen laporan yang diunggah oleh Ormawa.</p></div>

    <form method="GET" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_1fr_auto_auto] dark:border-slate-800 dark:bg-slate-900">
        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Jenis dokumen<select name="type" class="field-input mt-1"><option value="">Semua jenis</option><option value="lpj" @selected($type === 'lpj')>LPJ</option><option value="pop" @selected($type === 'pop')>PoP</option></select></label>
        <label class="text-sm font-medium text-slate-700 dark:text-slate-200">Rentang waktu<select name="period" class="field-input mt-1"><option value="all" @selected($period === 'all')>Semua waktu</option><option value="weekly" @selected($period === 'weekly')>Mingguan</option><option value="monthly" @selected($period === 'monthly')>Bulanan</option><option value="yearly" @selected($period === 'yearly')>Tahunan</option></select></label>
        <button class="self-end rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Terapkan</button><a href="{{ route('admin.reports.index') }}" class="self-end rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"><div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800"><thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60"><tr><th class="px-4 py-3">Dokumen</th><th class="px-4 py-3">Campaign</th><th class="px-4 py-3">Ormawa</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3 text-center">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
    @forelse ($reports as $report)
    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
        <td class="px-4 py-4"><div class="flex items-start gap-3"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $report->isPdf() ? 'bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-300' : 'bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300' }}"><x-ui-icon name="document" class="h-4 w-4" /></span><span class="min-w-0"><span class="block font-semibold text-slate-900 dark:text-white">{{ $report->title }}</span><span class="mt-1 block max-w-xs truncate text-xs text-slate-500" title="{{ $report->original_name }}">{{ $report->original_name }}</span><span class="mt-1 block text-xs text-slate-400">{{ number_format($report->file_size / 1048576, 2) }} MB</span></span></div></td>
        <td class="px-4 py-3 font-medium text-slate-700 dark:text-slate-200">{{ $report->campaign->title }}</td><td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $report->uploader->name }}</td>
        <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $report->type === 'lpj' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300' : 'bg-violet-50 text-violet-700 dark:bg-violet-950 dark:text-violet-300' }}">{{ strtoupper($report->type) }}</span><span class="mt-1 block text-xs text-slate-500">{{ $report->category }}</span></td>
        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $report->created_at->format('d/m/Y H:i') }}</td>
        <td class="px-4 py-3 text-center"><div class="flex justify-center gap-2">
            @if ($report->isPdf())<a target="_blank" rel="noopener" href="{{ route('admin.reports.preview', $report) }}" aria-label="Pratinjau laporan" title="Pratinjau PDF" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-300 text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 dark:border-slate-700 dark:hover:bg-indigo-950"><x-ui-icon name="preview" class="h-4 w-4" /></a>@else<button type="button" disabled aria-label="Pratinjau hanya tersedia untuk PDF" title="Pratinjau hanya tersedia untuk PDF" class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600"><x-ui-icon name="preview" class="h-4 w-4" /></button>@endif
            <a href="{{ route('admin.reports.download', $report) }}" aria-label="Unduh laporan" title="Unduh dokumen" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white transition hover:bg-indigo-700"><x-ui-icon name="download" class="h-4 w-4" /></a>
        </div></td>
    </tr>
    @empty
    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada dokumen yang cocok dengan filter ini.</td></tr>
    @endforelse
    </tbody></table></div><div class="p-4">{{ $reports->links() }}</div></div>
</div>
@endsection
