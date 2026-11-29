<nav class="space-y-1">
    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500" data-i18n="nav_ormawa">Ormawa</p>
    <a href="{{ route('ormawa.dashboard') }}" class="sidebar-link {{ request()->routeIs('ormawa.dashboard') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
        <span data-i18n="nav_dashboard">Ringkasan</span>
    </a>
    <a href="{{ route('ormawa.events.index') }}" class="sidebar-link {{ request()->routeIs('ormawa.events.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span data-i18n="nav_event">Event</span>
    </a>
    <a href="{{ route('ormawa.campaigns.index') }}" class="sidebar-link {{ request()->routeIs('ormawa.campaigns.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
        <span data-i18n="nav_campaign">Campaign</span>
    </a>
    <a href="{{ route('campaigns.public.index') }}" target="_blank" class="sidebar-link sidebar-link-muted">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
        <span data-i18n="nav_publication">Publikasi</span>
    </a>
    <a href="{{ route('ormawa.sponsorship-requests.index') }}" class="sidebar-link {{ request()->routeIs('ormawa.sponsorship-requests.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <span data-i18n="nav_sponsorship">Sponsorship</span>
    </a>
    <a href="{{ route('ormawa.reports.index') }}" class="sidebar-link {{ request()->routeIs('ormawa.reports.*') ? 'sidebar-link-active' : 'sidebar-link-muted' }}">
        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a2 2 0 01.707.293l5.414 5.414A2 2 0 0118 9v10a2 2 0 01-2 2z"/></svg>
        <span data-i18n="nav_reports">Laporan LPJ/PoP</span>
    </a>
</nav>
