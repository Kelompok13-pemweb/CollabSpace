@extends('layouts.app')

@section('title', 'Audit Trail')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Administrasi</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Audit Trail</h1>
        <p class="mt-1 text-sm text-slate-500">Riwayat aktivitas penting yang tercatat di CollabSpace.</p>
    </div>

    <form method="GET" class="flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <label class="min-w-64 flex-1 text-sm font-medium">Jenis aktivitas
            <select name="action" class="mt-1 w-full rounded-lg border-slate-300 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">Semua aktivitas</option>
                @foreach (['report.uploaded' => 'Upload laporan', 'report.previewed' => 'Pratinjau laporan', 'report.downloaded' => 'Unduh laporan', 'report.deleted' => 'Hapus laporan'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('action') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Filter</button>
        <a href="{{ route('admin.audit-logs.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/60">
                    <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Aktivitas</th><th class="px-4 py-3">Objek</th><th class="px-4 py-3">IP</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-600 dark:text-slate-300">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="px-4 py-3"><div class="font-medium text-slate-900 dark:text-white">{{ $log->user?->name ?? 'Pengguna dihapus' }}</div><div class="text-xs text-slate-500">{{ $log->user?->email }}</div></td>
                            <td class="px-4 py-3"><span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">{{ $log->action }}</span></td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ class_basename($log->auditable_type ?? '—') }} #{{ $log->auditable_id ?? '—' }}<div>{{ $log->new_values['title'] ?? $log->old_values['title'] ?? '' }}</div></td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada aktivitas yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
