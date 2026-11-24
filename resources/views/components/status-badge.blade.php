@props(['status' => 'pending'])
@php($styles = [
    'active' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-emerald-600/20 dark:ring-emerald-500/30',
    'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 ring-amber-600/20 dark:ring-amber-500/30',
    'suspended' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 ring-rose-600/20 dark:ring-rose-500/30',
    'approved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-emerald-600/20 dark:ring-emerald-500/30',
    'rejected' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 ring-rose-600/20 dark:ring-rose-500/30',
])
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize ring-1 ring-inset', $styles[$status] ?? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 ring-slate-500/20 dark:ring-slate-700']) }}>{{ str($status)->replace('_', ' ') }}</span>
