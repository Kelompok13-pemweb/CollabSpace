@extends('layouts.public')

@section('title', 'Daftar Campaign')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-10 space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900" data-public-i18n="campaigns_title">Campaign Sponsorship Terbit</h1>
            <p class="mt-1 text-sm text-slate-600" data-public-i18n="campaigns_description">Temukan peluang kolaborasi dan sponsorship dari berbagai event Ormawa.</p>
        </div>

        <form method="GET" action="{{ route('campaigns.public.index') }}" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" data-public-placeholder="search_placeholder" placeholder="Cari campaign, event, lokasi..."
                class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                <span data-public-i18n="search">Cari</span>
            </button>
        </form>
    </div>

    <div class="grid gap-6 md:grid-cols-3">
        @forelse ($campaigns as $campaign)
            <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="space-y-2">
                    <div class="text-xs font-semibold uppercase tracking-wide text-indigo-600">
                        {{ $campaign->event?->organizer ?? 'Ormawa' }}
                    </div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $campaign->title }}</h2>
                    <x-rich-text :content="$campaign->summary ?: $campaign->description" class="line-clamp-3 text-sm text-slate-600" />
                    @if ($campaign->event)
                        <div class="pt-2 text-xs text-slate-500">
                            <div>Tanggal: {{ $campaign->event->event_date->format('d M Y') }}</div>
                            <div>Lokasi: {{ $campaign->event->location }}</div>
                        </div>
                    @endif
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500">{{ $campaign->sponsorshipItems->count() }} <span data-public-i18n="needs">kebutuhan</span></span>
                    <a href="{{ route('campaigns.public.show', $campaign->slug) }}" class="rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        <span data-public-i18n="details">Lihat Detail</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 rounded-xl border border-slate-200 bg-white p-10 text-center text-slate-500" data-public-i18n="empty_campaigns">
                Belum ada campaign terbit yang sesuai pencarian.
            </div>
        @endforelse
    </div>

    {{ $campaigns->links() }}
</div>
@endsection
