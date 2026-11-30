@extends('layouts.app')

@section('title', 'Kelola Campaign & Proposal')

@section('content')
<div class="max-w-4xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $campaign->title }}</h1>
            <p class="text-sm text-slate-500">Status: <strong>{{ \App\Models\Campaign::STATUSES[$campaign->status] ?? $campaign->status }}</strong> · Event: {{ $campaign->event?->title }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('campaigns.public.show', $campaign->slug) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-700">
                <x-ui-icon name="preview" class="h-4 w-4" />
                Pratinjau Halaman
            </a>
            <a href="{{ route('ormawa.campaigns.index') }}" class="rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-semibold text-white">
                Kembali
            </a>
        </div>
    </div>

    @include('partials.alerts')

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 space-y-4">
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Proposal PDF</h2>
        @if ($campaign->proposal_path)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-lg bg-slate-50 p-4 dark:bg-slate-800">
                <div>
                    <div class="font-medium text-slate-900 dark:text-white">{{ $campaign->proposal_original_name }}</div>
                    <div class="text-xs text-slate-500">Ukuran: {{ number_format(($campaign->proposal_size ?? 0) / 1024, 1) }} KB</div>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'view']) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                        <x-ui-icon name="preview" class="h-4 w-4" />
                        Pratinjau di Browser
                    </a>
                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'download']) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-white">
                        <x-ui-icon name="download" class="h-4 w-4" />
                        Unduh PDF
                    </a>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500">Belum ada file proposal PDF yang diunggah.</p>
        @endif
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-3 text-base font-semibold text-slate-900 dark:text-white">Kebutuhan Sponsor</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($campaign->sponsorshipItems as $item)
                    <li class="rounded-lg border border-slate-100 p-3 dark:border-slate-800">
                        <span class="rounded bg-indigo-50 px-2 py-0.5 text-xs font-semibold uppercase text-indigo-700">{{ $item->type }}</span>
                        <span class="ml-1 font-medium">{{ $item->item_name }}</span>
                        @if ($item->target_amount)
                            <div class="mt-1 text-xs text-slate-500">Target: Rp {{ number_format((float) $item->target_amount, 0, ',', '.') }} · Qty: {{ $item->quantity }}</div>
                        @endif
                    </li>
                @empty
                    <li class="text-slate-500">Belum ada item kebutuhan.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-3 text-base font-semibold text-slate-900 dark:text-white">Benefit Sponsor</h2>
            <ul class="space-y-2 text-sm">
                @forelse ($campaign->benefits as $benefit)
                    <li class="rounded-lg border border-slate-100 p-3 dark:border-slate-800">
                        @if ($benefit->tier_or_category)
                            <span class="rounded bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">{{ $benefit->tier_or_category }}</span>
                        @endif
                        <div class="mt-1 font-medium">{{ $benefit->title }}</div>
                        @if ($benefit->description)
                            <div class="text-xs text-slate-500"><x-rich-text :content="$benefit->description" /></div>
                        @endif
                    </li>
                @empty
                    <li class="text-slate-500">Belum ada benefit.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
