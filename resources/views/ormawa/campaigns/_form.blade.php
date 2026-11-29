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
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" data-i18n="form_event_label">Pilih Event *</label>
            <select name="event_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="" data-i18n="form_event_placeholder">-- Pilih Event --</option>
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" @selected((int) old('event_id', $cmp?->event_id) === $ev->id)>
                        {{ $ev->title }} ({{ $ev->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" data-i18n="form_campaign_title">Judul Campaign *</label>
            <input type="text" name="title" value="{{ old('title', $cmp?->title) }}" required
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" data-i18n="form_campaign_summary">Ringkasan Campaign</label>
            <textarea name="summary" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('summary', $cmp?->summary) }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" data-i18n="form_campaign_description">Deskripsi Lengkap</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $cmp?->description) }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 dark:text-slate-200" data-i18n="form_proposal_upload">Upload Proposal Sponsorship (PDF, maks 5 MB)</label>
            <input type="file" name="proposal" accept="application/pdf,.pdf"
                class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
            @if ($cmp?->proposal_path)
                <p class="mt-1 text-xs text-slate-500">
                    <span data-i18n="form_current_file">File saat ini:</span> <strong>{{ $cmp->proposal_original_name }}</strong> —
                    <a href="{{ route('ormawa.campaigns.proposal', [$cmp, 'view']) }}" target="_blank" class="text-indigo-600 underline" data-i18n="form_preview">Pratinjau</a> |
                    <a href="{{ route('ormawa.campaigns.proposal', [$cmp, 'download']) }}" class="text-indigo-600 underline" data-i18n="form_download">Unduh</a>
                </p>
            @endif
        </div>
    </div>

    {{-- Kebutuhan Sponsor --}}
    <div class="border-t border-slate-200 pt-5 dark:border-slate-800">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white" data-i18n="form_sponsor_needs">Kebutuhan Sponsor</h2>
                <p class="text-xs text-slate-500" data-i18n="form_sponsor_needs_help">Tambahkan kebutuhan dalam bentuk uang, barang, atau jasa.</p>
            </div>
            <button type="button" id="add-item-btn" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <span data-i18n="form_add_need">+ Item Kebutuhan</span>
            </button>
        </div>

        <div id="items-container" class="space-y-3">
            @foreach ($items as $idx => $item)
                <div data-row class="grid gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-5 dark:border-slate-700">
                    <select name="items[{{ $idx }}][type]" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                        <option value="uang" data-i18n="form_money" @selected(($item['type'] ?? 'uang') === 'uang')>Uang</option>
                        <option value="barang" data-i18n="form_goods" @selected(($item['type'] ?? '') === 'barang')>Barang</option>
                        <option value="jasa" data-i18n="form_service" @selected(($item['type'] ?? '') === 'jasa')>Jasa</option>
                    </select>
                    <input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item['item_name'] ?? '' }}" placeholder="Nama kebutuhan *" data-i18n-placeholder="form_need_name"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <input type="number" step="0.01" name="items[{{ $idx }}][target_amount]" value="{{ $item['target_amount'] ?? '' }}" placeholder="Nominal (Rp)" data-i18n-placeholder="form_amount"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <input type="number" min="1" name="items[{{ $idx }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" placeholder="Qty" data-i18n-placeholder="form_quantity"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <input type="text" name="items[{{ $idx }}][notes]" value="{{ $item['notes'] ?? '' }}" placeholder="Catatan" data-i18n-placeholder="form_notes"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <button type="button" class="justify-self-end text-xs font-semibold text-rose-600 hover:text-rose-700 md:col-span-5" data-remove-row data-i18n="form_remove_row">Hapus</button>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Benefit Sponsor --}}
    <div class="border-t border-slate-200 pt-5 dark:border-slate-800">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white" data-i18n="form_promo_benefits">Benefit Promosi Sponsor</h2>
                <p class="text-xs text-slate-500" data-i18n="form_promo_benefits_help">Cantumkan benefit yang ditawarkan Ormawa kepada sponsor.</p>
            </div>
            <button type="button" id="add-benefit-btn" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                <span data-i18n="form_add_benefit">+ Benefit</span>
            </button>
        </div>

        <div id="benefits-container" class="space-y-3">
            @foreach ($benefits as $idx => $benefit)
                <div data-row class="grid gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-3 dark:border-slate-700">
                    <input type="text" name="benefits[{{ $idx }}][tier_or_category]" value="{{ $benefit['tier_or_category'] ?? '' }}" placeholder="Kategori / Tier (opsional)" data-i18n-placeholder="form_benefit_tier"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <input type="text" name="benefits[{{ $idx }}][title]" value="{{ $benefit['title'] ?? '' }}" placeholder="Judul benefit *" data-i18n-placeholder="form_benefit_title"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <input type="text" name="benefits[{{ $idx }}][description]" value="{{ $benefit['description'] ?? '' }}" placeholder="Keterangan benefit" data-i18n-placeholder="form_benefit_description"
                        class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                    <button type="button" class="justify-self-end text-xs font-semibold text-rose-600 hover:text-rose-700 md:col-span-3" data-remove-row data-i18n="form_remove_row">Hapus</button>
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
        row.className = 'grid gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-5 dark:border-slate-700';
        row.setAttribute('data-row', '');
        row.innerHTML = `
            <select name="items[${itemIndex}][type]" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
                <option value="uang" data-i18n="form_money">Uang</option>
                <option value="barang" data-i18n="form_goods">Barang</option>
                <option value="jasa" data-i18n="form_service">Jasa</option>
            </select>
            <input type="text" name="items[${itemIndex}][item_name]" placeholder="Nama kebutuhan *" data-i18n-placeholder="form_need_name" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="number" step="0.01" name="items[${itemIndex}][target_amount]" placeholder="Nominal (Rp)" data-i18n-placeholder="form_amount" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="number" min="1" name="items[${itemIndex}][quantity]" value="1" placeholder="Qty" data-i18n-placeholder="form_quantity" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="items[${itemIndex}][notes]" placeholder="Catatan" data-i18n-placeholder="form_notes" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <button type="button" class="justify-self-end text-xs font-semibold text-rose-600 hover:text-rose-700 md:col-span-5" data-remove-row data-i18n="form_remove_row">Hapus</button>
        `;
        container.appendChild(row);
        setAppLanguage(localStorage.getItem('collab_lang') || 'id');
        itemIndex++;
    });

    document.getElementById('add-benefit-btn')?.addEventListener('click', function () {
        const container = document.getElementById('benefits-container');
        const row = document.createElement('div');
        row.className = 'grid gap-3 rounded-lg border border-slate-200 p-3 md:grid-cols-3 dark:border-slate-700';
        row.setAttribute('data-row', '');
        row.innerHTML = `
            <input type="text" name="benefits[${benefitIndex}][tier_or_category]" placeholder="Kategori / Tier (opsional)" data-i18n-placeholder="form_benefit_tier" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="benefits[${benefitIndex}][title]" placeholder="Judul benefit *" data-i18n-placeholder="form_benefit_title" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <input type="text" name="benefits[${benefitIndex}][description]" placeholder="Keterangan benefit" data-i18n-placeholder="form_benefit_description" class="rounded-lg border border-slate-300 px-2.5 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            <button type="button" class="justify-self-end text-xs font-semibold text-rose-600 hover:text-rose-700 md:col-span-3" data-remove-row data-i18n="form_remove_row">Hapus</button>
        `;
        container.appendChild(row);
        setAppLanguage(localStorage.getItem('collab_lang') || 'id');
        benefitIndex++;
    });

    document.addEventListener('click', function (event) {
        const removeButton = event.target.closest('[data-remove-row]');
        if (removeButton) removeButton.closest('[data-row]')?.remove();
    });
});
</script>
