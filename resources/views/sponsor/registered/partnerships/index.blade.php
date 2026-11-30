@extends('layouts.app')
@section('title', 'Kemitraan Sponsor')
@section('content')
<div class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8"><div class="mb-6"><p class="text-sm font-semibold uppercase tracking-wide text-[#6C63FF]">SPONSOR / KEMITRAAN</p><h2 class="mt-1 text-2xl font-bold">Kemitraan Anda</h2><p class="mt-1 text-sm text-slate-500">Kesepakatan, pelaksanaan, dan kerja sama yang telah selesai.</p></div>
    <div class="grid gap-4 md:grid-cols-2">@forelse($partnerships as $partnership)<a href="{{ route('sponsor.partnerships.show', $partnership) }}" class="surface-card transition hover:-translate-y-0.5 hover:shadow-md"><div class="flex items-start justify-between gap-3"><div><p class="text-xs font-semibold uppercase text-[#6C63FF]">{{ $partnership->code }} · {{ $partnership->event->title }}</p><h3 class="mt-2 text-lg font-bold">{{ $partnership->campaign->title }}</h3><p class="mt-1 text-sm text-slate-500">{{ $partnership->user->name }} · {{ $partnership->event->event_date->format('d M Y') }}</p></div><x-status-badge :status="$partnership->status" /></div><div class="mt-4 text-sm text-slate-600 dark:text-slate-300"><x-rich-text :content="$partnership->campaign->summary" /></div><span class="mt-4 inline-block text-sm font-semibold text-[#6C63FF]">Lihat detail kemitraan →</span></a>@empty<x-empty-state class="md:col-span-2" title="Belum ada kemitraan" description="Kemitraan muncul setelah sponsor dan Ormawa menyetujui terms pada versi yang sama." />@endforelse</div>
    <div class="mt-5">{{ $partnerships->links() }}</div>
</div>
@endsection
