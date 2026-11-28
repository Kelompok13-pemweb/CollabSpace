@extends('layouts.app')
@section('title', 'Undangan Sponsorship')
@section('content')
<div class="mx-auto max-w-7xl p-4 sm:p-6 lg:p-8">
    @if(session('status'))<div class="mb-5 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('status') }}</div>@endif
    <div class="mb-6"><p class="text-sm font-semibold uppercase tracking-wide text-[#6C63FF]">SPONSOR / UNDANGAN</p><h2 class="mt-1 text-2xl font-bold">Undangan kolaborasi</h2><p class="mt-1 text-sm text-slate-500">Kelola undangan yang dikirimkan ke email {{ auth()->user()->email }}.</p></div>
    <div class="mb-5 flex gap-2"><a href="{{ route('sponsor.invitations.index') }}" class="{{ $tab === 'active' ? 'primary-button' : 'secondary-button' }}">Aktif</a><a href="{{ route('sponsor.invitations.index', ['tab' => 'history']) }}" class="{{ $tab === 'history' ? 'primary-button' : 'secondary-button' }}">Riwayat</a></div>
    <div class="space-y-3">@forelse($invitations as $invitation)<a href="{{ route('sponsor.invitations.show', $invitation) }}" class="surface-card flex flex-wrap items-center justify-between gap-4 transition hover:-translate-y-0.5 hover:shadow-md"><div class="min-w-0"><p class="text-xs font-semibold uppercase text-[#6C63FF]">{{ $invitation->code }} · {{ $invitation->event->title }}</p><h3 class="mt-1 truncate text-lg font-bold">{{ $invitation->campaign->title }}</h3><p class="mt-1 text-sm text-slate-500">Dari {{ $invitation->user->name }} · {{ $invitation->created_at->format('d M Y') }}</p></div><div class="flex items-center gap-3"><x-status-badge :status="$invitation->status" /><span class="font-semibold text-[#6C63FF]">Detail →</span></div></a>@empty<x-empty-state :title="$tab === 'active' ? 'Belum ada undangan aktif' : 'Riwayat masih kosong'" :description="$tab === 'active' ? 'Undangan yang dikirim ke email Anda akan muncul di sini.' : 'Undangan yang ditolak atau kedaluwarsa akan tercatat di sini.'" />@endforelse</div>
    <div class="mt-5">{{ $invitations->links() }}</div>
</div>
@endsection
