@extends('layouts.public')

@section('title', $campaign->title)

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10 space-y-8">
    @if (!$isPublished)
        <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900">
            <span data-public-i18n="preview_unpublished">Mode Pratinjau — Campaign ini berstatus</span> <strong data-public-status="{{ $campaign->status }}">{{ \App\Models\Campaign::STATUSES[$campaign->status] ?? $campaign->status }}</strong> <span data-public-i18n="preview_unpublished_suffix">dan belum dipublikasikan ke umum.</span>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                {{ $campaign->event?->organizer ?? 'Penyelenggara' }}
            </span>
            <a href="{{ route('campaigns.public.index') }}" class="text-sm font-medium text-slate-600 hover:underline" data-public-i18n="detail_back_to_campaigns">
                ← Kembali ke Daftar Campaign
            </a>
        </div>

        <h1 class="text-3xl font-bold text-slate-900">{{ $campaign->title }}</h1>
        @if ($campaign->summary)
            <x-rich-text :content="$campaign->summary" class="text-base text-slate-600" />
        @endif

        @if ($campaign->event)
            <div class="grid gap-4 rounded-xl bg-slate-50 p-4 text-sm md:grid-cols-3">
                <div>
                    <div class="text-xs text-slate-500" data-public-i18n="detail_event">Event</div>
                    <div class="font-semibold text-slate-900">{{ $campaign->event->title }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500" data-public-i18n="detail_event_time">Waktu Pelaksanaan</div>
                    <div class="font-semibold text-slate-900">{{ $campaign->event->event_date->format('d M Y, H:i') }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-500" data-public-i18n="detail_location">Lokasi</div>
                    <div class="font-semibold text-slate-900">{{ $campaign->event->location }}</div>
                </div>
            </div>
        @endif

        @if ($campaign->description)
            <x-rich-text :content="$campaign->description" class="pt-2 text-sm leading-relaxed text-slate-700" />
        @endif

        @if ($campaign->proposal_path)
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
                <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'view']) }}" target="_blank" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    <span data-public-i18n="detail_preview_proposal">Pratinjau Proposal PDF</span>
                </a>
                <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'download']) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <span data-public-i18n="detail_download_proposal">Unduh Proposal PDF</span>
                </a>
            </div>
        @endif
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-900" data-public-i18n="detail_sponsor_needs">Kebutuhan Sponsor</h2>
            <div class="space-y-3">
                @forelse ($campaign->sponsorshipItems as $item)
                    <div class="rounded-xl border border-slate-100 p-4">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-900">{{ $item->item_name }}</span>
                            <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold uppercase text-slate-700" data-public-type="{{ $item->type }}">{{ $item->type }}</span>
                        </div>
                        @if ($item->target_amount)
                            <div class="mt-1 text-sm font-medium text-indigo-700"><span data-public-i18n="detail_target">Target</span>: Rp {{ number_format((float) $item->target_amount, 0, ',', '.') }}</div>
                        @endif
                        <div class="mt-1 text-xs text-slate-500"><span data-public-i18n="detail_quantity">Jumlah</span>: {{ $item->quantity }}{{ $item->notes ? ' · ' . $item->notes : '' }}</div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500" data-public-i18n="detail_no_needs">Belum ada rincian kebutuhan sponsor.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-900" data-public-i18n="detail_sponsor_benefits">Benefit Sponsorship</h2>
            <div class="space-y-3">
                @forelse ($campaign->benefits as $benefit)
                    <div class="rounded-xl border border-slate-100 p-4">
                        @if ($benefit->tier_or_category)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">{{ $benefit->tier_or_category }}</span>
                        @endif
                        <div class="mt-1 font-semibold text-slate-900">{{ $benefit->title }}</div>
                        @if ($benefit->description)
                            <div class="mt-1 text-sm text-slate-600">{{ $benefit->description }}</div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500" data-public-i18n="detail_no_benefits">Belum ada rincian benefit sponsor.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if ($isPublished && $recommendations->isNotEmpty())
        <section class="rounded-2xl border border-slate-200 bg-gradient-to-br from-violet-50 to-sky-50 p-6 dark:border-slate-800 dark:from-slate-900 dark:to-slate-800">
            <p class="text-xs font-bold uppercase tracking-wide text-indigo-600" data-public-i18n="detail_recommendations_eyebrow">Untuk Anda</p>
            <h2 class="mt-1 text-xl font-bold text-slate-900" data-public-i18n="detail_recommendations_title">Campaign lain yang mungkin relevan</h2>
            <p class="mt-1 text-sm text-slate-600" data-public-i18n="detail_recommendations_help">Rekomendasi disusun dari kesamaan jenis dukungan yang dibutuhkan dan kebaruan campaign.</p>
            <div class="mt-4 grid gap-4 md:grid-cols-3">
                @foreach ($recommendations as $suggestion)
                    <a href="{{ route('campaigns.public.show', $suggestion->slug) }}" class="rounded-xl border border-white bg-white/90 p-4 transition hover:-translate-y-0.5 hover:shadow-md dark:border-slate-700 dark:bg-slate-800">
                        <h3 class="font-semibold text-slate-900">{{ $suggestion->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $suggestion->event?->title }} · {{ $suggestion->event?->location }}</p>
                        <p class="mt-3 text-xs text-indigo-600">{{ $suggestion->sponsorship_items_count ?? $suggestion->sponsorshipItems->count() }} <span data-public-i18n="detail_sponsor_needs">kebutuhan sponsor</span> · <span data-public-i18n="details">Lihat campaign</span> →</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
