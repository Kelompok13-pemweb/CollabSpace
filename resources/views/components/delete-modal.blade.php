@props([
    'action',
    'title' => 'Hapus data ini?',
    'buttonLabel' => 'Hapus',
    'method' => 'DELETE',
    'icon' => 'trash',
    'iconOnly' => false,
    'tooltip' => null,
])

@php($dialogId = 'delete-confirmation-'.\Illuminate\Support\Str::uuid())

<button type="button" @if($iconOnly) title="{{ $tooltip ?? $buttonLabel }}" @endif {{ $attributes->class(['text-rose-700']) }} onclick="document.getElementById('{{ $dialogId }}').showModal()">
    @if ($iconOnly)
        <x-ui-icon :name="$icon" class="h-4 w-4" />
        <span class="sr-only">{{ $buttonLabel }}</span>
    @else
        {{ $buttonLabel }}
    @endif
</button>

<dialog id="{{ $dialogId }}" class="app-dialog w-[min(28rem,calc(100%-2rem))] rounded-2xl p-0 shadow-2xl backdrop:bg-slate-950/50">
    <div class="space-y-4 p-5">
        <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
        <p class="text-sm text-slate-600">Tindakan ini tidak dapat dibatalkan.</p>
        <div class="flex justify-end gap-2">
            <button type="button" class="secondary-button" onclick="document.getElementById('{{ $dialogId }}').close()">Batal</button>
            <form method="POST" action="{{ $action }}">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif
                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">{{ $buttonLabel }}</button>
            </form>
        </div>
    </div>
</dialog>
