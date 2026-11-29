<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CollabSpace menghubungkan organisasi mahasiswa dan sponsor untuk mengelola kolaborasi dengan lebih terarah.">
    <script>document.documentElement.lang=localStorage.getItem('collab_lang')||'id';</script>
    <title>@yield('title', 'Kolaborasi yang berdampak') · CollabSpace</title>
    
    {{-- Favicon with cache buster --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    {{-- Dark Mode & Theme Initialization Script to prevent flicker (Defaults to light mode) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('collab_theme');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="public-smooth-scroll min-h-screen bg-[#FAFBFF] dark:bg-[#0B0F19] text-[#0F172A] dark:text-[#F8FAFC] antialiased">
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-[#131A2A]/90">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2"><img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 w-auto dark:hidden"><img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="hidden h-8 w-auto dark:block"></a>
            <div class="flex items-center gap-2">
                @auth<a class="secondary-button" href="{{ route(auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard')) }}" data-public-i18n="workspace">Workspace</a>@else<a class="secondary-button" href="{{ route('login') }}" data-public-i18n="login">Masuk</a>@endauth
                <div class="flex rounded-full border border-slate-200 p-0.5 text-xs font-semibold dark:border-slate-700"><button type="button" data-public-lang="id" class="rounded-full px-2.5 py-1">ID</button><button type="button" data-public-lang="en" class="rounded-full px-2.5 py-1">EN</button></div>
            </div>
        </div>
    </header>
    @yield('content')
    <script>
        (() => {
            const copy = {
                id: { workspace: 'Workspace', login: 'Masuk', campaigns_title: 'Campaign Sponsorship Terbit', campaigns_description: 'Temukan peluang kolaborasi dan sponsorship dari berbagai event Ormawa.', search_placeholder: 'Cari campaign, event, lokasi...', search: 'Cari', needs: 'kebutuhan', details: 'Lihat Detail', empty_campaigns: 'Belum ada campaign terbit yang sesuai pencarian.', detail_back_to_campaigns: '← Kembali ke Daftar Campaign', detail_event: 'Event', detail_event_time: 'Waktu Pelaksanaan', detail_location: 'Lokasi', detail_preview_proposal: 'Pratinjau Proposal PDF', detail_download_proposal: 'Unduh Proposal PDF', detail_sponsor_needs: 'Kebutuhan Sponsor', detail_target: 'Target', detail_quantity: 'Jumlah', detail_no_needs: 'Belum ada rincian kebutuhan sponsor.', detail_sponsor_benefits: 'Benefit Sponsorship', detail_no_benefits: 'Belum ada rincian benefit sponsor.', detail_recommendations_eyebrow: 'Untuk Anda', detail_recommendations_title: 'Campaign lain yang mungkin relevan', detail_recommendations_help: 'Rekomendasi disusun dari kesamaan jenis dukungan yang dibutuhkan dan kebaruan campaign.', preview_unpublished: 'Mode Pratinjau — Campaign ini berstatus', preview_unpublished_suffix: 'dan belum dipublikasikan ke umum.', type_uang: 'UANG', type_barang: 'BARANG', type_jasa: 'JASA', status_draft: 'Draft', status_pending_review: 'Menunggu tinjauan', status_published: 'Terbit', status_archived: 'Diarsipkan' },
                en: { workspace: 'Workspace', login: 'Sign in', campaigns_title: 'Published sponsorship campaigns', campaigns_description: 'Explore collaboration and sponsorship opportunities from student organization events.', search_placeholder: 'Search campaigns, events, locations...', search: 'Search', needs: 'needs', details: 'View details', empty_campaigns: 'No published campaigns match this search.', detail_back_to_campaigns: '← Back to campaigns', detail_event: 'Event', detail_event_time: 'Event date', detail_location: 'Location', detail_preview_proposal: 'Preview proposal PDF', detail_download_proposal: 'Download proposal PDF', detail_sponsor_needs: 'Sponsor needs', detail_target: 'Target', detail_quantity: 'Quantity', detail_no_needs: 'No sponsor needs have been listed.', detail_sponsor_benefits: 'Sponsorship benefits', detail_no_benefits: 'No sponsor benefits have been listed.', detail_recommendations_eyebrow: 'Recommended for you', detail_recommendations_title: 'Other campaigns you may like', detail_recommendations_help: 'Recommendations are based on similar support needs and recent campaign activity.', preview_unpublished: 'Preview — This campaign is currently', preview_unpublished_suffix: 'and has not been published publicly.', type_uang: 'MONEY', type_barang: 'GOODS', type_jasa: 'SERVICES', status_draft: 'Draft', status_pending_review: 'Pending review', status_published: 'Published', status_archived: 'Archived' }
            };
            function apply(lang) {
                localStorage.setItem('collab_lang', lang);
                document.documentElement.lang = lang;
                document.querySelectorAll('[data-public-i18n]').forEach(el => el.textContent = copy[lang][el.dataset.publicI18n]);
                document.querySelectorAll('[data-public-placeholder]').forEach(el => el.placeholder = copy[lang][el.dataset.publicPlaceholder]);
                document.querySelectorAll('[data-public-type]').forEach(el => {
                    const type = el.dataset.publicType;
                    el.textContent = copy[lang][`type_${type}`] || type;
                });
                document.querySelectorAll('[data-public-status]').forEach(el => {
                    const status = el.dataset.publicStatus;
                    el.textContent = copy[lang][`status_${status}`] || status;
                });
                document.querySelectorAll('[data-public-lang]').forEach(btn => btn.classList.toggle('bg-[#6C63FF] text-white', btn.dataset.publicLang === lang));
            }
            document.querySelectorAll('[data-public-lang]').forEach(btn => btn.addEventListener('click', () => apply(btn.dataset.publicLang)));
            apply(localStorage.getItem('collab_lang') || 'id');
        })();
    </script>
    @stack('scripts')
</body>
</html>
