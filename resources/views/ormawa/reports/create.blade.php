@extends('layouts.app')

@section('title', 'Unggah Laporan')

@section('content')
<div class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
    <header>
        <a href="{{ route('ormawa.reports.index') }}" class="text-sm font-medium text-indigo-600 hover:underline">← Kembali ke laporan</a>
        <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-white">Unggah LPJ / Bukti Promosi</h1>
        <p class="mt-1 text-sm text-slate-500">File disimpan secara privat dan hanya dapat diakses oleh pemilik campaign.</p>
    </header>

    <form method="POST" action="{{ route('ormawa.reports.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 dark:border-slate-800 dark:bg-slate-900">
        @csrf

        <div>
            <label for="sponsorship_request_id" class="field-label">Kemitraan sponsor <span class="font-normal text-slate-400">(opsional)</span></label>
            <select id="sponsorship_request_id" name="sponsorship_request_id" class="field-input">
                <option value="">Tidak terkait kemitraan</option>
                @foreach ($sponsorshipRequests as $partnership)
                    <option value="{{ $partnership->id }}" @selected(old('sponsorship_request_id') == $partnership->id)>{{ $partnership->code }} · {{ $partnership->campaign->title }}</option>
                @endforeach
            </select>
            <p class="mt-1.5 text-xs text-slate-500">Pilih kemitraan ongoing atau completed agar sponsor dapat mengakses laporan ini.</p>
            @error('sponsorship_request_id')<p class="mt-1 text-xs text-rose-600">Pilih kemitraan yang cocok dengan campaign.</p>@enderror
        </div>

        <div>
            <label for="campaign_id" class="field-label">Campaign <span class="text-rose-500">*</span></label>
            <select id="campaign_id" name="campaign_id" required class="field-input">
                <option value="">Pilih campaign</option>
                @foreach ($campaigns as $campaign)
                    <option value="{{ $campaign->id }}" @selected(old('campaign_id') == $campaign->id)>{{ $campaign->title }}</option>
                @endforeach
            </select>
            @error('campaign_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="type" class="field-label">Jenis dokumen <span class="text-rose-500">*</span></label>
                <select id="type" name="type" required class="field-input">
                    <option value="lpj" @selected(old('type', 'lpj') === 'lpj')>LPJ — Laporan Pertanggungjawaban</option>
                    <option value="pop" @selected(old('type') === 'pop')>PoP — Proof of Promotion</option>
                </select>
                @error('type')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="category" class="field-label">Kategori <span class="text-rose-500">*</span></label>
                <input id="category" name="category" value="{{ old('category') }}" required maxlength="100" placeholder="Contoh: Dokumentasi Instagram" class="field-input">
                @error('category')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="title" class="field-label">Judul dokumen <span class="text-rose-500">*</span></label>
            <input id="title" name="title" value="{{ old('title') }}" required maxlength="160" placeholder="Contoh: LPJ kegiatan dan bukti promosi" class="field-input">
            @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="field-label">Deskripsi <span class="font-normal text-slate-400">(opsional)</span></label>
            <textarea id="description" name="description" rows="4" maxlength="5000" class="field-input min-h-28 resize-y" placeholder="Jelaskan isi dokumen atau bukti promosi...">{{ old('description') }}</textarea>
            @error('description')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="file" class="field-label">File <span class="text-rose-500">*</span></label>
            <input id="file" type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp" class="field-input p-2 file:mr-3 file:rounded-lg file:border-0 file:bg-violet-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-violet-700 dark:file:bg-slate-700 dark:file:text-violet-200">
            <p class="mt-1.5 text-xs text-slate-500">Format PDF/JPG/PNG/WEBP, maksimal 10 MB.</p>
            @error('file')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
            <a href="{{ route('ormawa.reports.index') }}" class="secondary-button">Batal</a>
            <button type="submit" class="primary-button">Unggah Dokumen</button>
        </div>
    </form>
</div>
@endsection
