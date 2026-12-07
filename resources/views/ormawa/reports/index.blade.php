@extends('layouts.app')

@section('title', 'Laporan LPJ/PoP')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div><p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Dokumentasi Sponsorship</p><h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Laporan LPJ & Bukti Promosi</h1><p class="mt-1 text-sm text-slate-500">Kelola laporan pertanggungjawaban dan bukti promosi campaign.</p></div>
        <a href="{{ route('ormawa.reports.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ Unggah Dokumen</a>
    </div>

    @if (session('success'))<div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif

    <form method="GET" class="flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <label class="min-w-48 text-sm font-medium">Jenis dokumen<select name="type" class="field-input mt-1"><option value="">Semua</option><option value="lpj" @selected(request('type') === 'lpj')>LPJ</option><option value="pop" @selected(request('type') === 'pop')>Proof of Promotion</option></select></label>
        <label class="min-w-48 text-sm font-medium">Rentang waktu<select name="period" class="field-input mt-1"><option value="all" @selected($period === 'all')>Semua waktu</option><option value="weekly" @selected($period === 'weekly')>Mingguan</option><option value="monthly" @selected($period === 'monthly')>Bulanan</option><option value="yearly" @selected($period === 'yearly')>Tahunan</option></select></label>
        <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Terapkan</button><a href="{{ route('ormawa.reports.index') }}" class="px-3 py-2 text-sm text-slate-500">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60"><tr><th class="px-4 py-3">Dokumen</th><th class="px-4 py-3">Campaign</th><th class="px-4 py-3">Jenis / Kategori</th><th class="px-4 py-3">Pengunggah</th><th class="px-4 py-3">Waktu</th><th class="px-4 py-3 text-center">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($reports as $report)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('ormawa.reports.show', $report) }}" class="font-semibold text-indigo-600 hover:underline">{{ $report->title }}</a>
                            <div class="mt-1 text-xs text-slate-500">{{ $report->original_name }} · {{ number_format($report->file_size / 1048576, 2) }} MB</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                            {{ $report->campaign->title }}
                            @if ($report->sponsorshipRequest)
                                <span class="mt-1 block text-xs text-indigo-600">{{ $report->sponsorshipRequest->code }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $report->type === 'lpj' ? 'bg-blue-50 text-blue-700' : 'bg-violet-50 text-violet-700' }}">{{ strtoupper($report->type) }}</span>
                            <div class="mt-1 text-xs text-slate-500">{{ $report->category }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $report->uploader->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-slate-500">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('ormawa.reports.show', $report) }}" aria-label="Lihat detail laporan" title="Lihat detail" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800"><x-ui-icon name="preview" class="h-4 w-4" /></a>
                                <x-delete-modal :action="route('ormawa.reports.destroy', $report)" title="Hapus dokumen laporan ini?" button-label="Hapus laporan" icon="trash" tooltip="Hapus laporan" :icon-only="true" aria-label="Hapus laporan" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-100" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center"><div class="font-semibold text-slate-700 dark:text-slate-200">Belum ada dokumen laporan</div><p class="mt-1 text-sm text-slate-500">Unggah LPJ atau bukti promosi campaign kamu.</p></td></tr>
                @endforelse
            </tbody>
        </table></div><div class="p-4">{{ $reports->links() }}</div>
    </div>
</div>
@endsection
