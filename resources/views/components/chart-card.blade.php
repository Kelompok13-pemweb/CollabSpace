@props(['id', 'title', 'subtitle' => 'Aktivitas kolaborasi', 'series' => [], 'labels' => [], 'period' => 'weekly'])
<section class="surface-card">
    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="font-bold text-slate-800 dark:text-white">{{ $title }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
        </div>
        <form method="GET" action="{{ route(auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard')) }}" class="flex gap-1 rounded-lg bg-slate-100 p-1 dark:bg-slate-800" aria-label="Pilih rentang aktivitas">
            @foreach (['weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'] as $key => $label)
                <button name="period" value="{{ $key }}" class="rounded-md px-2 py-1 text-xs font-semibold {{ $period === $key ? 'bg-white text-indigo-700 shadow-sm dark:bg-slate-700 dark:text-indigo-300' : 'text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-white' }}">{{ $label }}</button>
            @endforeach
        </form>
    </div>
    <div id="{{ $id }}" data-chart data-series="{{ json_encode($series) }}" data-labels="{{ json_encode($labels) }}" class="min-h-64"></div>
</section>
