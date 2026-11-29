@props(['title' => 'Belum ada data', 'description' => 'Data akan muncul di sini setelah tersedia.', 'titleKey' => null, 'descriptionKey' => null])
<div {{ $attributes->class('rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-white dark:bg-[#131A2A] px-6 py-10 text-center') }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#6C63FF]/10 text-[#6C63FF]"><x-ui-icon name="inbox" class="h-6 w-6" /></div>
    <h3 class="mt-3 font-semibold text-slate-800 dark:text-white" @if($titleKey) data-i18n="{{ $titleKey }}" @elseif($title === 'Belum ada aktivitas') data-i18n="activity_empty" @endif>{{ $title }}</h3>
    <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400" @if($descriptionKey) data-i18n="{{ $descriptionKey }}" @elseif($title === 'Belum ada aktivitas') data-i18n="activity_empty_description" @endif>{{ $description }}</p>
    {{ $slot }}
</div>
