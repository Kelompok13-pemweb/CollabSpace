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
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                @forelse ($campaigns as $campaign)
                    @php
                        $badgeClass = match($campaign->status) {
                            'draft' => 'bg-slate-100 text-slate-700',
                            'pending_review' => 'bg-amber-100 text-amber-800',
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
                        </td>
                        <td class="px-4 py-3">
                            @if ($campaign->proposal_path)
                                <div class="flex flex-wrap gap-2 text-xs">
                                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'view']) }}" target="_blank" class="font-medium text-indigo-600 hover:underline">
                                        Pratinjau PDF
                                    </a>
                                    <a href="{{ route('ormawa.campaigns.proposal', [$campaign, 'download']) }}" class="font-medium text-slate-600 hover:underline">
                                        Unduh
                                    </a>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">Belum ada PDF</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                            {{ $campaign->sponsorship_items_count }} kebutuhan · {{ $campaign->benefits_count }} benefit
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex flex-wrap justify-end gap-1.5">
                                <a href="{{ route('ormawa.campaigns.show', $campaign) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Kelola
                                </a>
                                <a href="{{ route('campaigns.public.show', $campaign->slug) }}" target="_blank" class="rounded-md border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100">
                                    Pratinjau
                                </a>

                                @if ($campaign->canBeEdited())
                                    <a href="{{ route('ormawa.campaigns.edit', $campaign) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Edit
                                    </a>
                                @endif

                                @if ($campaign->status === 'draft')
                                    <form action="{{ route('ormawa.campaigns.submit-review', $campaign) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-amber-500 px-2.5 py-1 text-xs font-semibold text-white hover:bg-amber-600">
                                            Ajukan Review
                                        </button>
                                    </form>
                                    <form action="{{ route('ormawa.campaigns.destroy', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Hapus draft campaign ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-100">
                                            Hapus Draft
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($campaign->status, ['draft', 'pending_review'], true))
                                    <form action="{{ route('ormawa.campaigns.publish', $campaign) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700">
                                            Terbitkan
                                        </button>
                                    </form>
                                @endif

                                @if ($campaign->status !== 'archived')
                                    <form action="{{ route('ormawa.campaigns.archive', $campaign) }}" method="POST" class="inline" onsubmit="return confirm('Arsipkan campaign ini?')">
                                        @csrf
                                        <button type="submit" class="rounded-md bg-slate-700 px-2.5 py-1 text-xs font-semibold text-white hover:bg-slate-800">
                                            Arsipkan
                                        </button>
                                    </form>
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