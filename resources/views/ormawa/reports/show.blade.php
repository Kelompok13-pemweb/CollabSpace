@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <a href="{{ route('ormawa.reports.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">← Kembali ke laporan</a>
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-wrap items-start justify-between gap-3"><div><span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">{{ strtoupper($report->type) }}</span><h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">{{ $report->title }}</h1><p class="mt-1 text-sm text-slate-500">{{ $report->campaign->title }}</p></div><a href="{{ route('ormawa.reports.download', $report) }}" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white"><x-ui-icon name="download" class="h-4 w-4" /><span>Unduh file</span></a></div>
        <dl class="mt-6 grid gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2 dark:border-slate-800"><div><dt class="text-xs font-semibold uppercase text-slate-500">Kategori</dt><dd class="mt-1 text-sm">{{ $report->category }}</dd></div><div><dt class="text-xs font-semibold uppercase text-slate-500">Pengunggah</dt><dd class="mt-1 text-sm">{{ $report->uploader->name }}</dd></div><div><dt class="text-xs font-semibold uppercase text-slate-500">Waktu unggah</dt><dd class="mt-1 text-sm">{{ $report->created_at->format('d M Y H:i') }}</dd></div><div><dt class="text-xs font-semibold uppercase text-slate-500">Ukuran file</dt><dd class="mt-1 text-sm">{{ number_format($report->file_size / 1048576, 2) }} MB</dd></div><div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase text-slate-500">Deskripsi</dt><dd class="mt-1 text-sm"><x-rich-text :content="$report->description ?: 'Tidak ada deskripsi.'" /></dd></div><div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase text-slate-500">Nama file</dt><dd class="mt-1 break-all text-sm">{{ $report->original_name }}</dd></div></dl>
        @if ($report->isPdf())<div class="mt-6"><a href="{{ route('ormawa.reports.preview', $report) }}" target="_blank" rel="noopener" class="rounded-lg border border-indigo-200 px-4 py-2 text-sm font-semibold text-indigo-700">Buka pratinjau PDF</a></div>@endif
    </div>
</div>
@endsection
