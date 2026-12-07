@extends('layouts.app')

@section('title', 'Campaign Saya')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Campaign Saya</h1>
            <p class="text-sm text-slate-500">Alur status: Draft → Pending Review → Published → Archived.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('ormawa.events.create') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                + Event
            </a>
            <a href="{{ route('ormawa.campaigns.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                + Buat Campaign
            </a>
        </div>
    </div>

    @include('partials.alerts')

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('ormawa.campaigns.index') }}"
            class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ !$statusFilter ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
            Semua
        </a>
        @foreach ($statuses as $key => $label)
            <a href="{{ route('ormawa.campaigns.index', ['status' => $key]) }}"
                class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusFilter === $key ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500 dark:bg-slate-800/50">
                <tr>
                    <th class="px-4 py-3">Campaign & Event</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Proposal PDF</th>
                    <th class="px-4 py-3">Item / Benefit</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($campaigns as $campaign)
                    @php
                        $badgeClass = match($campaign->status) {
                            'draft' => 'bg-slate-100 text-slate-700',
                            'pending_review' => 'bg-amber-100 text-amber-800',
                            'revision_requested' => 'bg-orange-100 text-orange-800',
                            'rejected' => 'bg-rose-100 text-rose-800',
                            'published' => 'bg-emerald-100 text-emerald-800',
                            'archived' => 'bg-rose-100 text-rose-800',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold text-slate-900 dark:text-white">{{ $campaign->title }}</div>
                            <div class="text-xs text-slate-500">Event: {{ $campaign->event?->title ?? '-' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                {{ \App\Models\Campaign::STATUSES[$campaign->status] ?? $campaign->status }}
                            </span>
                            @if ($campaign->status === \App\Models\Campaign::STATUS_PENDING_REVIEW)
                                <p class="mt-1 max-w-48 text-xs text-amber-700">Menunggu keputusan admin.</p>
                            @elseif (in_array($campaign->status, [\App\Models\Campaign::STATUS_REVISION_REQUESTED, \App\Models\Campaign::STATUS_REJECTED], true) && $campaign->review_notes)
                                <p class="mt-1 max-w-48 text-xs text-rose-700">{{ $campaign->review_notes }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($campaign->proposal_path)
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'view']) }}" target="_blank" class="font-medium text-indigo-600 hover:underline">
                                        <span class="inline-flex items-center gap-1"><x-ui-icon name="preview" class="h-3.5 w-3.5" />Pratinjau PDF</span>
                                    </a>
                                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'download']) }}" class="font-medium text-slate-600 hover:underline">
                                        <span class="inline-flex items-center gap-1"><x-ui-icon name="download" class="h-3.5 w-3.5" />Unduh</span>
                                    </a>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">Belum ada PDF</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                            {{ $campaign->sponsorship_items_count }} kebutuhan · {{ $campaign->benefits_count }} benefit
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex flex-wrap justify-center gap-1.5">
                                <a href="{{ route('ormawa.campaigns.show', $campaign) }}" aria-label="Kelola campaign" title="Kelola" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50">
                                    <x-ui-icon name="manage" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('campaigns.public.show', $campaign->slug) }}" target="_blank" aria-label="Pratinjau campaign" title="Pratinjau" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                                    <x-ui-icon name="preview" class="h-4 w-4" />
                                </a>

                                @if ($campaign->canBeEdited())
                                    <a href="{{ route('ormawa.campaigns.edit', $campaign) }}" aria-label="Edit campaign" title="Edit campaign" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-300 text-slate-700 hover:bg-slate-50"><x-ui-icon name="edit" class="h-4 w-4" /></a>
                                @else
                                    <button type="button" disabled aria-label="Edit campaign tidak tersedia untuk status ini" title="Edit tersedia untuk Draft atau campaign yang perlu revisi" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md border border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600"><x-ui-icon name="edit" class="h-4 w-4" /></button>
                                @endif

                                @if (in_array($campaign->status, [\App\Models\Campaign::STATUS_DRAFT, \App\Models\Campaign::STATUS_REVISION_REQUESTED, \App\Models\Campaign::STATUS_REJECTED], true))
                                    <form action="{{ route('ormawa.campaigns.submit-review', $campaign) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" aria-label="Ajukan review" title="Ajukan review ke admin" class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-amber-500 text-white hover:bg-amber-600"><x-ui-icon name="submit" class="h-4 w-4" /></button>
                                    </form>
                                @else
                                    <button type="button" disabled aria-label="Ajukan review tidak tersedia untuk status ini" title="Aksi tersedia untuk Draft, Perlu Revisi, atau Ditolak" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md bg-slate-100 text-slate-300 dark:bg-slate-800 dark:text-slate-600"><x-ui-icon name="submit" class="h-4 w-4" /></button>
                                @endif

                                @if ($campaign->status === \App\Models\Campaign::STATUS_DRAFT && $campaign->sponsorship_requests_count === 0)
                                    <x-delete-modal :action="route('ormawa.campaigns.destroy', $campaign)" title="Hapus draft campaign ini secara permanen?" button-label="Hapus Draft" icon="trash" tooltip="Hapus draft" :icon-only="true" aria-label="Hapus draft" class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-rose-50 text-rose-700 hover:bg-rose-100" />
                                @else
                                    <button type="button" disabled aria-label="Campaign tidak bisa dihapus" title="Hapus tersedia hanya untuk Draft tanpa riwayat sponsorship" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md bg-slate-100 text-slate-300 dark:bg-slate-800 dark:text-slate-600"><x-ui-icon name="trash" class="h-4 w-4" /></button>
                                @endif

                                @if (in_array($campaign->status, [\App\Models\Campaign::STATUS_REVISION_REQUESTED, \App\Models\Campaign::STATUS_REJECTED], true))
                                    <form action="{{ route('ormawa.campaigns.return-to-draft', $campaign) }}" method="POST" class="inline">@csrf<button type="submit" aria-label="Kembalikan ke Draft" title="Kembalikan ke Draft agar bisa diedit" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100"><x-ui-icon name="revision" class="h-4 w-4" /></button></form>
                                @else
                                    <button type="button" disabled aria-label="Kembalikan ke Draft tidak tersedia" title="Kembali ke Draft hanya tersedia setelah revisi atau penolakan admin" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md border border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600"><x-ui-icon name="revision" class="h-4 w-4" /></button>
                                @endif

                                @if ($campaign->status !== 'archived')
                                    <x-delete-modal :action="route('ormawa.campaigns.archive', $campaign)" method="POST" title="Arsipkan campaign ini?" button-label="Arsipkan" icon="archive" tooltip="Arsipkan campaign" :icon-only="true" aria-label="Arsipkan campaign" class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-slate-700 text-white hover:bg-slate-800" />
                                @else
                                    <button type="button" disabled aria-label="Campaign sudah diarsipkan" title="Campaign ini sudah diarsipkan" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-md bg-slate-100 text-slate-300 dark:bg-slate-800 dark:text-slate-600"><x-ui-icon name="archive" class="h-4 w-4" /></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            Belum ada campaign. Klik <strong>+ Buat Campaign</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $campaigns->links() }}
</div>
@endsection
