@php $ev = $event ?? null; @endphp

<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Judul Event *</label>
        <input type="text" name="title" value="{{ old('title', $ev?->title) }}" required
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        <x-form-error field="title" />
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Tanggal & Waktu Pelaksanaan *</label>
        <input type="datetime-local" name="event_date"
            value="{{ old('event_date', $ev?->event_date?->format('Y-m-d\TH:i')) }}" required
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        <x-form-error field="event_date" />
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Status Event *</label>
        <select name="status" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
            @foreach (['upcoming' => 'Upcoming', 'ongoing' => 'Ongoing', 'finished' => 'Finished', 'cancelled' => 'Cancelled'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $ev?->status ?? 'upcoming') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-form-error field="status" />
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Lokasi *</label>
        <input type="text" name="location" value="{{ old('location', $ev?->location) }}" required
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        <x-form-error field="location" />
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Penyelenggara (Ormawa/Panitia) *</label>
        <input type="text" name="organizer" value="{{ old('organizer', $ev?->organizer) }}" required
            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">
        <x-form-error field="organizer" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Deskripsi Singkat</label>
        <textarea name="description" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('description', $ev?->description) }}</textarea>
        <x-form-error field="description" />
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 dark:text-slate-200">Informasi Tambahan Acara (rundown, target peserta, kontak)</label>
        <textarea name="event_info" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800">{{ old('event_info', $ev?->event_info) }}</textarea>
        <x-form-error field="event_info" />
    </div>
</div>
