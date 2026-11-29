@php
    $sponsorInvitationCount = \App\Models\SponsorshipRequest::query()
        ->whereRaw('LOWER(sponsor_email) = ?', [mb_strtolower(auth()->user()->email)])
        ->whereIn('status', ['pending', 'negotiating'])
        ->count();
@endphp
<nav class="space-y-1">
    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500" data-i18n="nav_sponsor">Sponsor</p>
    <a href="{{ route('sponsor.dashboard') }}" class="sidebar-link {{ request()->routeIs('sponsor.dashboard') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
        <span data-i18n="nav_dashboard">Dashboard</span>
    </a>
    <a href="{{ route('sponsor.invitations.index') }}" class="sidebar-link {{ request()->routeIs('sponsor.invitations.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <span class="flex-1" data-i18n="nav_invitations">Undangan</span>
        @if ($sponsorInvitationCount > 0)<span class="rounded-full bg-[#6C63FF] px-2 py-0.5 text-[10px] font-bold text-white">{{ $sponsorInvitationCount }}</span>@endif
    </a>
    <a href="{{ route('sponsor.partnerships.index') }}" class="sidebar-link {{ request()->routeIs('sponsor.partnerships.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span data-i18n="nav_partnerships">Kemitraan</span>
    </a>
    <a href="{{ route('sponsor.reports.index') }}" class="sidebar-link {{ request()->routeIs('sponsor.reports.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span data-i18n="nav_reports">Laporan LPJ/PoP</span>
    </a>
</nav>
