@props(['id', 'title', 'subtitle' => 'Aktivitas tujuh hari terakhir', 'series' => [], 'labels' => []])
<section class="surface-card">
    <div class="mb-4 flex items-start justify-between">
        <div>
            <h2 class="font-bold text-slate-800 dark:text-white" data-i18n="activity_chart_title">{{ $title }}</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400" data-i18n="activity_chart_subtitle">{{ $subtitle }}</p>
        </div>
        <span class="rounded-lg bg-[#6C63FF]/10 px-2.5 py-1.5 text-xs font-semibold text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="activity_period">7 hari</span>
    </div>
    <div id="{{ $id }}" data-chart data-series="{{ json_encode($series) }}" data-labels="{{ json_encode($labels) }}" class="min-h-64"></div>
</section>
