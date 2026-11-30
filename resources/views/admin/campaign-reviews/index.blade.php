@extends('layouts.app')

@section('title', 'Review Campaign')

@section('content')
<main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <header>
        <x-page-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.dashboard')], ['label' => 'Review Campaign']]" />
        <p class="text-sm font-semibold text-violet-600">MODERASI CAMPAIGN</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Antrean Review Campaign</h1>
        <p class="mt-2 text-sm text-slate-500">Periksa isi campaign dan proposal, lalu terbitkan, minta revisi, atau tolak dengan catatan.</p>
    </header>

    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>
    @endif

    @forelse ($campaigns as $campaign)
        <article class="surface-card space-y-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $campaign->title }}</h2>
                        <x-status-badge status="pending_review" />
                    </div>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $campaign->user->name }} · {{ $campaign->user->email }} · Event: {{ $campaign->event->title }}</p>
                    <p class="mt-1 text-xs text-slate-500">Diajukan {{ $campaign->submitted_at?->format('d/m/Y H:i') ?? $campaign->created_at->format('d/m/Y H:i') }}</p>
                </div>
                @if ($campaign->proposal_path)
                    <div class="flex gap-2">
                        <a target="_blank" rel="noopener" href="{{ route('admin.campaign-reviews.proposal', [$campaign, 'view']) }}" class="secondary-button"><x-ui-icon name="preview" class="h-4 w-4" /><span>Lihat proposal</span></a>
                        <a href="{{ route('admin.campaign-reviews.proposal', [$campaign, 'download']) }}" class="secondary-button"><x-ui-icon name="download" class="h-4 w-4" /><span>Unduh PDF</span></a>
                    </div>
                @else
                    <span class="rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800">Tidak ada proposal PDF</span>
                @endif
            </div>

            <div class="grid gap-5 border-t border-slate-100 pt-4 dark:border-slate-800 lg:grid-cols-2">
                <div>
                    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Ringkasan campaign</h3>
                    <x-rich-text :content="$campaign->summary ?: 'Tidak ada ringkasan.'" class="mt-2 text-sm text-slate-600 dark:text-slate-300" />
                    @if ($campaign->description)
                        <details class="mt-3 text-sm">
                            <summary class="cursor-pointer font-medium text-violet-700">Lihat deskripsi lengkap</summary>
                            <x-rich-text :content="$campaign->description" class="mt-2 text-slate-600 dark:text-slate-300" />
                        </details>
                    @endif
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Kebutuhan sponsor</h3>
                        <ul class="mt-2 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            @forelse ($campaign->sponsorshipItems as $item)
                                <li class="rounded-lg bg-slate-50 p-2 dark:bg-slate-800"><span class="font-medium">{{ $item->item_name }}</span> · {{ ucfirst($item->type) }} · Qty {{ $item->quantity }}@if($item->target_amount) · Rp{{ number_format((float) $item->target_amount, 0, ',', '.') }}@endif @if($item->notes)<span class="block text-xs text-slate-500"><x-rich-text :content="$item->notes" /></span>@endif</li>
                            @empty
                                <li class="text-slate-500">Belum ada kebutuhan.</li>
                            @endforelse
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">Benefit sponsor</h3>
                        <ul class="mt-2 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            @forelse ($campaign->benefits as $benefit)
                                <li class="rounded-lg bg-slate-50 p-2 dark:bg-slate-800"><span class="font-medium">{{ $benefit->title }}</span>@if($benefit->tier_or_category) · {{ $benefit->tier_or_category }}@endif @if($benefit->description)<span class="block text-xs text-slate-500"><x-rich-text :content="$benefit->description" /></span>@endif</li>
                            @empty
                                <li class="text-slate-500">Belum ada benefit.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 border-t border-slate-100 pt-4 dark:border-slate-800 sm:grid-cols-[auto_1fr_1fr] sm:items-end">
                <form method="POST" action="{{ route('admin.campaign-reviews.approve', $campaign) }}">
                    @csrf
                    <button class="primary-button" type="submit"><x-ui-icon name="publish" class="h-4 w-4" /><span>Setujui & terbitkan</span></button>
                </form>
                <form method="POST" action="{{ route('admin.campaign-reviews.revision', $campaign) }}" class="space-y-2">
                    @csrf
                    <label class="field-label" for="revision-notes-{{ $campaign->id }}">Catatan revisi</label>
                    <textarea id="revision-notes-{{ $campaign->id }}" name="review_notes" class="field-input plain-textarea min-h-24" placeholder="Jelaskan bagian yang perlu diperbaiki"></textarea>
                    <button class="secondary-button" type="submit"><x-ui-icon name="revision" class="h-4 w-4" /><span>Minta revisi</span></button>
                </form>
                <form method="POST" action="{{ route('admin.campaign-reviews.reject', $campaign) }}" class="space-y-2">
                    @csrf
                    <label class="field-label" for="reject-notes-{{ $campaign->id }}">Alasan penolakan</label>
                    <textarea id="reject-notes-{{ $campaign->id }}" name="review_notes" class="field-input plain-textarea min-h-24" placeholder="Jelaskan alasan penolakan"></textarea>
                    <button class="secondary-button border-rose-200 text-rose-700" type="submit"><x-ui-icon name="close" class="h-4 w-4" /><span>Tolak campaign</span></button>
                </form>
            </div>
        </article>
    @empty
        <x-empty-state title="Antrean review kosong" description="Campaign yang diajukan Ormawa akan muncul di sini." />
    @endforelse

    <div>{{ $campaigns->links() }}</div>
</main>
@endsection
