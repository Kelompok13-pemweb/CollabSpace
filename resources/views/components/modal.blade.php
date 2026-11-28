@props(['id', 'title' => 'Konfirmasi'])
<dialog id="{{ $id }}" {{ $attributes->class('w-full max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm') }}>
    <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-slate-900 dark:text-white">{{ $title }}</h2>
            <button type="button" data-modal-close="{{ $id }}" class="rounded-lg p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Tutup">×</button>
        </div>
    </div>
    <div class="p-6 text-slate-600 dark:text-slate-300">{{ $slot }}</div>
</dialog>
