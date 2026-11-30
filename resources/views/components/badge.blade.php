@props(['status' => null])

@if ($status)
    <x-status-badge :status="$status" {{ $attributes }} />
@else
    <span {{ $attributes->class(['inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200']) }}>{{ $slot }}</span>
@endif
