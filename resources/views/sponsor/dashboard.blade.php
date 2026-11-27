@extends('layouts.app')
@section('title', 'Dashboard Sponsor')
@section('content')
<div class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
    <div class="mb-6"><p class="text-sm font-semibold uppercase tracking-wide text-[#6C63FF]">Sponsor Workspace</p><h2 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Selamat datang, {{ auth()->user()->name }}</h2><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau undangan, kemitraan, dan laporan dari organisasi yang bekerja sama dengan Anda.</p></div>
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <article class="surface-card"><p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p><p class="mt-3 text-3xl font-bold text-slate-900 dark:text-white">{{ $stat['value'] }}</p><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $stat['trend'] }}</p></article>
        @endforeach
    </section>
    <div class="mt-6 grid gap-5 xl:grid-cols-2">
        <section class="surface-card"><div class="mb-4 flex items-center justify-between gap-3"><div><h2 class="font-bold text-slate-900 dark:text-white">Undangan terbaru</h2><p class="mt-1 text-sm text-slate-500">Perlu ditinjau atau sedang dinegosiasikan.</p></div><a href="{{ route('sponsor.invitations.index') }}" class="text-sm font-semibold text-[#6C63FF]">Semua undangan →</a></div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">@forelse($latestInvitations as $invitation)<a href="{{ route('sponsor.invitations.show', $invitation) }}" class="flex items-center justify-between gap-4 py-3"><span class="min-w-0"><span class="block truncate text-sm font-semibold">{{ $invitation->campaign->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $invitation->event->title }} · {{ $invitation->sponsor_name }}</span></span><x-status-badge :status="$invitation->status" /></a>@empty<x-empty-state title="Belum ada undangan" description="Undangan sponsorship yang ditujukan ke email akun ini akan muncul di sini." />@endforelse</div>
        </section>
        <section class="surface-card"><div class="mb-4 flex items-center justify-between gap-3"><div><h2 class="font-bold text-slate-900 dark:text-white">Kemitraan terbaru</h2><p class="mt-1 text-sm text-slate-500">Kesepakatan dan pelaksanaan kerja sama.</p></div><a href="{{ route('sponsor.partnerships.index') }}" class="text-sm font-semibold text-[#6C63FF]">Semua kemitraan →</a></div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800">@forelse($latestPartnerships as $partnership)<a href="{{ route('sponsor.partnerships.show', $partnership) }}" class="flex items-center justify-between gap-4 py-3"><span class="min-w-0"><span class="block truncate text-sm font-semibold">{{ $partnership->campaign->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $partnership->event->title }} · {{ $partnership->sponsor_name }}</span></span><x-status-badge :status="$partnership->status" /></a>@empty<x-empty-state title="Belum ada kemitraan" description="Kemitraan akan tercatat setelah kedua pihak menyetujui versi terms yang sama." />@endforelse</div>
        </section>
    </div>
</div>
@endsection
