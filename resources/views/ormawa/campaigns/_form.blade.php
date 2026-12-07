@php
    $cmp = $campaign ?? null;
    $items = old('items', $cmp ? $cmp->sponsorshipItems->map(fn($i) => [
        'type' => $i->type,
        'item_name' => $i->item_name,
        'target_amount' => $i->target_amount,
        'quantity' => $i->quantity,
        'notes' => $i->notes,
    ])->toArray() : [['type' => 'uang', 'item_name' => '', 'target_amount' => '', 'quantity' => 1, 'notes' => '']]);

    $benefits = old('benefits', $cmp ? $cmp->benefits->map(fn($b) => [
        'tier_or_category' => $b->tier_or_category,
        'title' => $b->title,
        'description' => $b->description,
    ])->toArray() : [['tier_or_category' => '', 'title' => '', 'description' => '']]);
@endphp

<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Pilih Event *</label>
            <select name="event_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="">-- Pilih Event --</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" @selected((int) old('event_id', $cmp?->event_id) === $ev->id)>
                        {{ $ev->title }} ({{ $ev->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            <x-form-error field="event_id" />
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Judul Campaign *</label>
            <input type="text" name="title" value="{{ old('title', $cmp?->title) }}" required
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <x-form-error field="title" />
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Ringkasan Campaign</label>
            <textarea name="summary" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('summary', $cmp?->summary) }}</textarea>
            <x-form-error field="summary" />
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $cmp?->description) }}</textarea>
            <x-form-error field="description" />
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Upload Proposal Sponsorship (PDF, maks 5 MB)</label>
            <input type="file" name="proposal" accept="application/pdf,.pdf"
                class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            <x-form-error field="proposal" />
            @if ($cmp?->proposal_path)
                <p class="mt-1 text-xs text-slate-500">
                    <span>File saat ini:</span> <strong>{{ $cmp->proposal_original_name }}</strong> —
                    <a href="{{ route('ormawa.campaigns.proposal', [$cmp, 'view']) }}" target="_blank" class="text-indigo-600 underline">Pratinjau</a> |
                    <a href="{{ route('ormawa.campaigns.proposal', [$cmp, 'download']) }}" class="text-indigo-600 underline">Unduh</a>
                </p>
            @endif
        </div>
    </div>

    {{-- Kebutuhan Sponsor --}}
    <div class="border-t border-slate-200 pt-5 dark:border-slate-800">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Kebutuhan Sponsor</h2>
                <p class="text-xs text-slate-500">Tambahkan kebutuhan dalam bentuk uang, barang, atau jasa.</p>
                <p class="mt-1 text-xs text-slate-500">Nominal adalah perkiraan nilai dalam rupiah, Qty jumlah unit, dan Catatan untuk rincian ukuran atau spesifikasi.</p>
            </div>
            <button type="button" id="add-item-btn" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <span>+ Item Kebutuhan</span>
            </button>
        </div>

        <div id="items-container" class="space-y-3">
            @foreach ($items as $idx => $item)
                <div data-row class="grid items-center gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-[minmax(7rem,1fr)_minmax(8rem,1.2fr)_minmax(8rem,1fr)_minmax(4rem,.55fr)_minmax(8rem,1fr)_2rem] dark:border-slate-700">
                    <div class="min-w-0"><select name="items[{{ $idx }}][type]" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        <option value="uang" @selected(($item['type'] ?? 'uang') === 'uang')>Uang</option><option value="barang" @selected(($item['type'] ?? '') === 'barang')>Barang</option><option value="jasa" @selected(($item['type'] ?? '') === 'jasa')>Jasa</option>
                    </select><x-form-error :field="'items.'.$idx.'.type'" /></div>
                    <div class="min-w-0"><input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item['item_name'] ?? '' }}" placeholder="Nama kebutuhan *" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'items.'.$idx.'.item_name'" /></div>
                    <div class="min-w-0"><input type="number" step="0.01" name="items[{{ $idx }}][target_amount]" value="{{ isset($item['target_amount']) && $item['target_amount'] !== '' ? number_format((float) $item['target_amount'], 0, '.', '') : '' }}" placeholder="Nominal (Rp)" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'items.'.$idx.'.target_amount'" /></div>
                    <div class="min-w-0"><input type="number" min="1" name="items[{{ $idx }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" placeholder="Qty" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'items.'.$idx.'.quantity'" /></div>
                    <div class="min-w-0"><input type="text" name="items[{{ $idx }}][notes]" value="{{ $item['notes'] ?? '' }}" placeholder="Catatan" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'items.'.$idx.'.notes'" /></div>
                    <button type="button" aria-label="Hapus kebutuhan" title="Hapus kebutuhan" class="inline-flex h-6 w-6 items-center justify-center border-0 bg-transparent p-0 text-rose-500 shadow-none transition hover:bg-rose-50 hover:text-rose-700 dark:hover:bg-rose-950/40" data-remove-row>
                        <x-ui-icon name="trash" class="h-4 w-4" />
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Benefit Sponsor --}}
    <div class="border-t border-slate-200 pt-5 dark:border-slate-800">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Benefit Promosi Sponsor</h2>
                <p class="text-xs text-slate-500">Cantumkan benefit yang ditawarkan Ormawa kepada sponsor.</p>
            </div>
            <button type="button" id="add-benefit-btn" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <span>+ Benefit</span>
            </button>
        </div>

        <div id="benefits-container" class="space-y-3">
            @foreach ($benefits as $idx => $benefit)
                <div data-row class="grid items-center gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_2rem] dark:border-slate-700">
                    <div class="min-w-0"><input type="text" name="benefits[{{ $idx }}][tier_or_category]" value="{{ $benefit['tier_or_category'] ?? '' }}" placeholder="Kategori / Tier (opsional)" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'benefits.'.$idx.'.tier_or_category'" /></div>
                    <div class="min-w-0"><input type="text" name="benefits[{{ $idx }}][title]" value="{{ $benefit['title'] ?? '' }}" placeholder="Judul benefit *" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'benefits.'.$idx.'.title'" /></div>
                    <div class="min-w-0"><input type="text" name="benefits[{{ $idx }}][description]" value="{{ $benefit['description'] ?? '' }}" placeholder="Keterangan benefit" class="w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><x-form-error :field="'benefits.'.$idx.'.description'" /></div>
                    <button type="button" aria-label="Hapus benefit" title="Hapus benefit" class="inline-flex h-6 w-6 items-center justify-center border-0 bg-transparent p-0 text-rose-500 shadow-none transition hover:bg-rose-50 hover:text-rose-700 dark:hover:bg-rose-950/40" data-remove-row>
                        <x-ui-icon name="trash" class="h-4 w-4" />
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let itemIndex = {{ count($items) }};
    let benefitIndex = {{ count($benefits) }};

    document.getElementById('add-item-btn')?.addEventListener('click', function () {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'grid items-center gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-[minmax(7rem,1fr)_minmax(8rem,1.2fr)_minmax(8rem,1fr)_minmax(4rem,.55fr)_minmax(8rem,1fr)_2rem] dark:border-slate-700';
        row.setAttribute('data-row', '');
        row.innerHTML = `
            <select name="items[${itemIndex}][type]" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="uang">Uang</option>
                <option value="barang">Barang</option>
                <option value="jasa">Jasa</option>
            </select>
            <input type="text" name="items[${itemIndex}][item_name]" placeholder="Nama kebutuhan *" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="number" step="0.01" name="items[${itemIndex}][target_amount]" placeholder="Nominal (Rp)" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="number" min="1" name="items[${itemIndex}][quantity]" value="1" placeholder="Qty" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="items[${itemIndex}][notes]" placeholder="Catatan" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <button type="button" aria-label="Hapus kebutuhan" title="Hapus kebutuhan" class="inline-flex h-6 w-6 items-center justify-center border-0 bg-transparent p-0 text-rose-500 shadow-none transition hover:bg-rose-50 hover:text-rose-700 dark:hover:bg-rose-950/40" data-remove-row>
                <x-ui-icon name="trash" class="h-4 w-4" />
            </button>
        `;
        container.appendChild(row);
        itemIndex++;
    });

    document.getElementById('add-benefit-btn')?.addEventListener('click', function () {
        const container = document.getElementById('benefits-container');
        const row = document.createElement('div');
        row.className = 'grid items-center gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_minmax(0,1fr)_2rem] dark:border-slate-700';
        row.setAttribute('data-row', '');
        row.innerHTML = `
            <input type="text" name="benefits[${benefitIndex}][tier_or_category]" placeholder="Kategori / Tier (opsional)" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="benefits[${benefitIndex}][title]" placeholder="Judul benefit *" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="benefits[${benefitIndex}][description]" placeholder="Keterangan benefit" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <button type="button" aria-label="Hapus benefit" title="Hapus benefit" class="inline-flex h-6 w-6 items-center justify-center border-0 bg-transparent p-0 text-rose-500 shadow-none transition hover:bg-rose-50 hover:text-rose-700 dark:hover:bg-rose-950/40" data-remove-row>
                <x-ui-icon name="trash" class="h-4 w-4" />
            </button>
        `;
        container.appendChild(row);
        benefitIndex++;
    });

    document.addEventListener('click', function (event) {
        const removeButton = event.target.closest('[data-remove-row]');
        if (removeButton) removeButton.closest('[data-row]')?.remove();
    });
});
</script>
