<section class="surface-card h-full">
    <div class="mb-3">
        <h2 class="font-bold text-slate-800 dark:text-white" data-i18n="data_summary_title">Ringkasan data workspace</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400" data-i18n="data_summary_description">Jumlah data saat ini. Pilih baris untuk membuka modul terkait.</p>
    </div>
    <div class="divide-y divide-slate-100 dark:divide-slate-800">
        @foreach($dataSummary as $row)
            <a href="{{ $row['url'] }}" class="flex items-center justify-between gap-4 py-3 transition-colors hover:text-[#6C63FF]">
                <span class="text-sm text-slate-600 dark:text-slate-300" data-i18n="{{ $row['key'] }}">{{ $row['label'] }}</span>
                <span class="inline-flex min-w-8 items-center justify-center rounded-lg bg-slate-100 px-2 py-1 text-sm font-bold text-slate-800 dark:bg-slate-800 dark:text-slate-100">{{ $row['value'] }}</span>
            </a>
        @endforeach
    </div>
</section>
