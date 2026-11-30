@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.'])
<div {{ $attributes->class('rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-[#131A2A] px-6 py-10 text-center') }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#6C63FF]/10 text-[#6C63FF]"><x-ui-icon name="inbox" class="h-6 w-6" /></div>
    <h3 class="mt-3 font-semibold text-slate-800 dark:text-white">{{ $title }}</h3>
    <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
    {{ $slot }}
</div>
