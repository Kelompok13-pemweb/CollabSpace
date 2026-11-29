@extends('layouts.app')

@section('title', 'Buat Campaign')
@section('titleKey', 'campaign_create_title')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white" data-i18n="campaign_create_title">Buat Campaign</h1>
        <p class="text-sm text-slate-500" data-i18n="campaign_create_help">Campaign baru akan tersimpan sebagai Draft dan dapat dilengkapi proposal PDF, kebutuhan, serta benefit.</p>
    </div>

    @include('partials.alerts')

    <form action="{{ route('ormawa.campaigns.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @include('ormawa.campaigns._form')

        <div class="flex justify-end gap-3">
            <a href="{{ route('ormawa.campaigns.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700" data-i18n="form_cancel">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700" data-i18n="form_save_draft">Simpan Draft</button>
        </div>
    </form>
</div>
@endsection
