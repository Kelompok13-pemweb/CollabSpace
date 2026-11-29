@extends('layouts.app')

@section('title', 'Edit Campaign')
@section('titleKey', 'campaign_edit_title')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white" data-i18n="campaign_edit_title">Edit Campaign</h1>
        <p class="text-sm text-slate-500"><span data-i18n="campaign_edit_help">Perbarui detail campaign:</span> {{ $campaign->title }}</p>
    </div>

    @include('partials.alerts')

    <form action="{{ route('ormawa.campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @method('PUT')
        @include('ormawa.campaigns._form', ['campaign' => $campaign])

        <div class="flex justify-end gap-3">
            <a href="{{ route('ormawa.campaigns.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700" data-i18n="form_cancel">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700" data-i18n="form_save_changes">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
