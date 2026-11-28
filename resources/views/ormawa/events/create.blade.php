@extends('layouts.app')

@section('title', 'Tambah Event')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Tambah Event</h1>
        <p class="text-sm text-slate-500">Isi detail acara sebelum menghubungkannya dengan campaign sponsorship.</p>
    </div>

    @include('partials.alerts')

    <form action="{{ route('ormawa.events.store') }}" method="POST" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        @csrf
        @include('ormawa.events._form')

        <div class="flex justify-end gap-3">
            <a href="{{ route('ormawa.events.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Event</button>
        </div>
    </form>
</div>
@endsection