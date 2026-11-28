@extends('layouts.app')

@section('title', 'Manajemen Event')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Manajemen Event</h1>
            <p class="text-sm text-slate-500">Kelola data acara Ormawa (status event terpisah dari status sponsorship request).</p>
        </div>
        <a href="{{ route('ormawa.events.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            + Tambah Event
        </a>
    </div>

    @include('partials.alerts')

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3">Judul Event</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Lokasi & Penyelenggara</th>
                    <th class="px-4 py-3">Status Event</th>
                    <th class="px-4 py-3">Campaign</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($events as $event)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                            <div>{{ $event->title }}</div>
                            @if ($event->description)
                                <div class="line-clamp-1 text-xs font-normal text-slate-500">{{ $event->description }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                            {{ $event->event_date->format('d M Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                            <div>{{ $event->location }}</div>
                            <div class="text-xs text-slate-400">{{ $event->organizer }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold capitalize text-slate-700">
                                {{ $event->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">
                            {{ $event->campaigns_count }} campaign
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('ormawa.events.edit', $event) }}" class="inline-block rounded-md border border-slate-300 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                Edit
                            </a>
                            <form action="{{ route('ormawa.events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Hapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                            Belum ada data event. Klik <strong>+ Tambah Event</strong> untuk membuat acara pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $events->links() }}
</div>
@endsection