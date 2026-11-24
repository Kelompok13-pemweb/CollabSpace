@extends('layouts.public')
@section('title', 'CollabSpace · Platform Kolaborasi Sponsorship Mahasiswa')
@section('content')
@php
    $dashboardRoute = auth()->check()
        ? (auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard'))
        : 'login';
@endphp

{{-- Navbar --}}
<header class="fixed inset-x-0 top-0 z-40 bg-white/90 dark:bg-[#131A2A]/90 backdrop-blur-md border-b border-slate-100 dark:border-slate-800 transition-all">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 lg:px-8" aria-label="Navigasi utama">
        {{-- Logo Bar --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 max-w-[170px] w-auto object-contain dark:hidden">
            <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="h-8 max-w-[170px] w-auto object-contain hidden dark:block">
        </a>

        {{-- Desktop Navigation Links (Ordered from Tentang Kami, S&K removed from top nav) --}}
        <div class="hidden items-center gap-7 text-sm font-semibold text-slate-600 dark:text-slate-300 md:flex">
            <a href="#tentang" class="transition hover:text-[#6C63FF]" data-i18n="nav_about">Tentang Kami</a>
            <a href="#fitur" class="transition hover:text-[#6C63FF]" data-i18n="nav_features">Fitur</a>
            <a href="#cara-kerja" class="transition hover:text-[#6C63FF]" data-i18n="nav_how_it_works">Cara Kerja</a>
            <a href="#untuk-siapa" class="transition hover:text-[#6C63FF]" data-i18n="nav_audience">Untuk Siapa</a>
        </div>

        {{-- Actions: Language Selector, Theme Toggle, Auth Buttons --}}
        <div class="flex items-center gap-2 sm:gap-3">
            {{-- Language Toggle (ID / EN) --}}
            <div class="toggle-pill">
                <button type="button" onclick="setLandingLanguage('id')" id="lang-btn-id" class="toggle-pill-btn active">ID</button>
                <button type="button" onclick="setLandingLanguage('en')" id="lang-btn-en" class="toggle-pill-btn">EN</button>
            </div>

            {{-- Dark / Light Mode Toggle --}}
            <button type="button" onclick="toggleTheme()" class="rounded-xl p-2 text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Ganti mode terang/gelap">
                {{-- Sun Icon (shown in dark mode) --}}
                <svg id="theme-icon-sun" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                {{-- Moon Icon (shown in light mode) --}}
                <svg id="theme-icon-moon" class="h-5 w-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>

            <div class="hidden sm:flex items-center gap-2">
                <a href="{{ route($dashboardRoute) }}" class="rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-700 dark:text-slate-200 transition hover:bg-slate-100 dark:hover:bg-slate-800" data-i18n="btn_dashboard">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Masuk' }}
                </a>
                @guest
                    <a href="{{ route('register') }}" class="primary-button text-xs px-4 py-2.5" data-i18n="btn_register">
                        Daftar Ormawa ✨
                    </a>
                @endguest
            </div>

            {{-- Mobile Hamburger Button --}}
            <button id="mobile-nav-toggle" onclick="toggleLandingMenu()" class="rounded-xl p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 md:hidden" aria-label="Toggle navigation">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </nav>

    {{-- Mobile Navigation Dropdown --}}
    <div id="landing-mobile-menu" class="hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-[#131A2A] px-5 py-4 md:hidden shadow-lg">
        <div class="space-y-1">
            <a href="#tentang" onclick="toggleLandingMenu()" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800" data-i18n="nav_about">Tentang Kami</a>
            <a href="#fitur" onclick="toggleLandingMenu()" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800" data-i18n="nav_features">Fitur</a>
            <a href="#cara-kerja" onclick="toggleLandingMenu()" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800" data-i18n="nav_how_it_works">Cara Kerja</a>
            <a href="#untuk-siapa" onclick="toggleLandingMenu()" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800" data-i18n="nav_audience">Untuk Siapa</a>
        </div>
        <div class="mt-4 flex flex-col gap-2 border-t border-slate-100 dark:border-slate-800 pt-3">
            <a href="{{ route($dashboardRoute) }}" class="rounded-xl border border-slate-200 dark:border-slate-700 py-2.5 text-center text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800" data-i18n="btn_dashboard">
                {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
            </a>
            @guest
                <a href="{{ route('register') }}" class="primary-button justify-center py-2.5 text-sm" data-i18n="btn_register">
                    Daftar Ormawa Sekarang
                </a>
            @endguest
        </div>
    </div>
</header>

<main>
    {{-- Hero Section (Bright, youthful Gen-Z vibe) --}}
    <section class="landing-hero relative overflow-hidden px-5 pb-16 pt-28 sm:pt-36 lg:min-h-[700px] lg:px-8 lg:pb-20">
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 lg:grid-cols-[1.1fr_.9fr] lg:gap-12">
            <div class="max-w-xl" data-animate>
                <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#6C63FF]/20 bg-white dark:bg-[#1E293B] px-3.5 py-1.5 text-xs font-semibold text-[#6C63FF] dark:text-[#A5A0FF] shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-[#51CF66] animate-pulse"></span>
                    <span data-i18n="hero_badge">Platform Sponsorship Mahasiswa Terdepan</span>
                </div>
                <h1 class="text-4xl font-extrabold leading-[1.15] tracking-tight text-slate-900 dark:text-white sm:text-5xl lg:text-[3.4rem]">
                    <span data-i18n="hero_title_1">Bikin Acara Kampus Makin Nyata bareng</span> <span class="landing-gradient-text" data-i18n="hero_title_2">Mitra Terbaik.</span>
                </h1>
                <p class="mt-5 max-w-lg text-base leading-relaxed text-slate-600 dark:text-slate-300 sm:text-lg" data-i18n="hero_desc">
                    CollabSpace adalah ruang kolaborasi praktis untuk organisasi mahasiswa (Ormawa) dan sponsor industri. Ajukan proposal, pantau persetujuan, dan kelola pendanaan tanpa drama.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ auth()->check() ? route($dashboardRoute) : route('register') }}" class="primary-button justify-center px-6 py-3.5 text-sm" data-i18n="hero_btn_main">
                        {{ auth()->check() ? 'Buka Dashboard' : 'Mulai Daftarkan Ormawa' }}
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="#tentang" class="inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#1E293B] px-6 py-3.5 text-sm font-semibold text-slate-700 dark:text-slate-200 shadow-sm transition hover:border-[#6C63FF] hover:text-[#6C63FF]" data-i18n="hero_btn_secondary">
                        Pelajari Tentang Kami
                    </a>
                </div>
                <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-slate-200/60 dark:border-slate-800 pt-6 text-xs font-semibold text-slate-500 dark:text-slate-400">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 text-[11px]">✓</span>
                        <span data-i18n="badge_free">100% Gratis untuk Ormawa</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-950 text-blue-700 dark:text-blue-400 text-[11px]">✓</span>
                        <span data-i18n="badge_verified">Verifikasi Akun Terpercaya</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-violet-100 dark:bg-violet-950 text-violet-700 dark:text-violet-400 text-[11px]">✓</span>
                        <span data-i18n="badge_notif">Notifikasi Real-time</span>
                    </div>
                </div>
            </div>

            {{-- Interactive Preview Card --}}
            <div class="relative mx-auto w-full max-w-[500px]" data-animate>
                <div class="absolute -inset-4 rounded-3xl bg-gradient-to-r from-[#6C63FF]/15 to-[#339AF0]/15 blur-2xl"></div>
                <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-[#131A2A] p-5 shadow-xl sm:p-6">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('img/logo-mark.png') }}" alt="Logo" class="h-9 w-9 object-contain">
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white" data-i18n="preview_title">Ruang Kolaborasi Ormawa</p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Festival Kreatif & Karir Mahasiswa 2026</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-emerald-50 dark:bg-emerald-950 px-2.5 py-1 text-xs font-bold text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-900" data-i18n="preview_status">
                            Proposal Disetujui ✓
                        </span>
                    </div>

                    {{-- Campaign Card Detail --}}
                    <div class="mt-4 rounded-xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="rounded-md bg-[#6C63FF]/10 px-2 py-0.5 text-[10px] font-bold text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="preview_campaign_badge">
                                    KEMITRAAN AKTIF
                                </span>
                                <h3 class="mt-2 text-base font-bold text-slate-800 dark:text-slate-100">BEM Fakultas Teknik × PT Inovasi Digital</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" data-i18n="preview_package">Paket Sponsorship Platinum & Media Partner</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">
                                <span data-i18n="preview_target_label">Target Dana Terpenuhi</span>
                                <span class="text-[#6C63FF] dark:text-[#A5A0FF]">Rp 35.000.000 / Rp 40.000.000</span>
                            </div>
                            <div class="h-2.5 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#6C63FF] to-[#339AF0]" style="width: 87.5%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Action Metrics --}}
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-[#1E293B] p-3.5 shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#6C63FF]/10 text-[#6C63FF] text-xs font-bold">📋</span>
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400" data-i18n="preview_metric_1">Proposal Terkirim</p>
                            </div>
                            <p class="mt-2 text-xl font-bold text-slate-800 dark:text-slate-100">12 Berkas</p>
                            <p class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium" data-i18n="preview_metric_1_sub">8 telah disetujui</p>
                        </div>
                        <div class="rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-[#1E293B] p-3.5 shadow-sm">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#339AF0]/10 text-[#339AF0] text-xs font-bold">🤝</span>
                                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400" data-i18n="preview_metric_2">Mitra Terhubung</p>
                            </div>
                            <p class="mt-2 text-xl font-bold text-slate-800 dark:text-slate-100">6 Perusahaan</p>
                            <p class="text-[10px] text-[#339AF0] dark:text-[#74C0FC] font-medium" data-i18n="preview_metric_2_sub">Aktif berdiskusi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ecosystem bar --}}
        <div class="relative mx-auto mt-14 max-w-7xl border-t border-slate-200/70 dark:border-slate-800 pt-8 lg:mt-16">
            <p class="text-center text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400" data-i18n="eco_title">Ekosistem Saling Mendukung Antar Sivitas & Industri</p>
            <div class="mt-6 grid grid-cols-3 text-center gap-4">
                <div class="p-2">
                    <p class="text-2xl font-extrabold text-[#6C63FF] dark:text-[#A5A0FF] sm:text-3xl">100+</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300 sm:text-sm" data-i18n="eco_stat_1">Organisasi Mahasiswa</p>
                </div>
                <div class="p-2 border-x border-slate-200 dark:border-slate-800">
                    <p class="text-2xl font-extrabold text-[#339AF0] dark:text-[#74C0FC] sm:text-3xl">50+</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300 sm:text-sm" data-i18n="eco_stat_2">Mitra Sponsor & Industri</p>
                </div>
                <div class="p-2">
                    <p class="text-2xl font-extrabold text-[#51CF66] dark:text-[#69DB7C] sm:text-3xl">100%</p>
                    <p class="mt-1 text-xs font-medium text-slate-600 dark:text-slate-300 sm:text-sm" data-i18n="eco_stat_3">Proses Terarah & Transparan</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 1. Tentang Kami Section (Ordered first per user request) --}}
    <section id="tentang" class="scroll-mt-20 px-5 py-16 sm:py-20 lg:px-8 bg-white dark:bg-[#131A2A]">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-3xl text-center" data-animate>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#FFA94D]/15 px-3 py-1 text-xs font-bold text-[#FFA94D]">
                    <span>💡</span> <span data-i18n="about_badge">Tentang CollabSpace</span>
                </div>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl" data-i18n="about_title">
                    Lahir Dari Keresahan Mahasiswa, Dibangun Untuk Kemajuan Bersama.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600 dark:text-slate-300" data-i18n="about_desc">
                    Setiap panitia kampus pasti pernah merasakan lelahnya mengirim puluhan proposal fisik tanpa kepastian kabar. 
                    <strong>CollabSpace</strong> hadir untuk merombak tradisi sponsorship konvensional menjadi ekosistem digital yang transparan, terukur, dan saling menguntungkan.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3" data-animate>
                <div class="rounded-2xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-6 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#6C63FF]/10 text-2xl">
                        🎯
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="about_card_1_title">Misi Kami</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="about_card_1_desc">
                        Menjembatani organisasi mahasiswa dan mitra perusahaan agar proses sponsorship berjalan cepat, transparan, dan dapat dipertanggungjawabkan.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-6 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#339AF0]/10 text-2xl">
                        🚀
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="about_card_2_title">Visi Kami</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="about_card_2_desc">
                        Menjadi standar utama platform sponsorship dan kemitraan kegiatan mahasiswa nomor 1 di seluruh perguruan tinggi Indonesia.
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-6 text-center shadow-sm">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#51CF66]/10 text-2xl">
                        ❤️
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="about_card_3_title">Nilai Mahasiswa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="about_card_3_desc">
                        Integritas, kolaborasi terbuka, dan dorongan tak terbatas bagi generasi muda untuk menciptakan karya berdampak nyata bagi masyarakat.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Fitur Section --}}
    <section id="fitur" class="scroll-mt-20 px-5 py-16 sm:py-20 lg:px-8 bg-[#FAFBFF] dark:bg-[#0B0F19] border-t border-slate-100 dark:border-slate-800">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-2xl text-center" data-animate>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#6C63FF]/10 px-3 py-1 text-xs font-bold text-[#6C63FF] dark:text-[#A5A0FF]">
                    <span>✨</span> <span data-i18n="features_badge">Fitur Andalan</span>
                </div>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl" data-i18n="features_title">
                    Semua Kebutuhan Sponsorship Jadi Lebih Ringan.
                </h2>
                <p class="mt-3 text-base text-slate-500 dark:text-slate-400" data-i18n="features_desc">
                    Dirancang spesifik buat kultur mahasiswa zaman now yang serba cepat, praktis, dan anti-ribet.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <article class="landing-feature" data-animate>
                    <span class="landing-feature-icon from-[#6C63FF] to-[#A5A0FF]">📁</span>
                    <h3 class="mt-5 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="feat_1_title">Kirim Proposal Digital</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="feat_1_desc">
                        Nggak perlu cetak berlembar-lembar kertas lagi. Unggah berkas proposal & rincian kegiatan ke sistem dalam hitungan detik.
                    </p>
                </article>

                <article class="landing-feature" data-animate>
                    <span class="landing-feature-icon from-[#339AF0] to-[#74C0FC]">🔔</span>
                    <h3 class="mt-5 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="feat_2_title">Notifikasi Persetujuan Real-time</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="feat_2_desc">
                        Setiap perubahan status dari pengajuan hingga persetujuan mitra langsung dikabarkan ke dashboard tanpa harus nunggu kabar lama.
                    </p>
                </article>

                <article class="landing-feature" data-animate>
                    <span class="landing-feature-icon from-[#51CF66] to-[#8CE99A]">📊</span>
                    <h3 class="mt-5 text-lg font-bold text-slate-800 dark:text-slate-100" data-i18n="feat_3_title">Laporan & Export Dokumen</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="feat_3_desc">
                        Unduh ringkasan snapshot ke format PDF dan Excel untuk keperluan LPJ (Laporan Pertanggungjawaban) kemahasiswaan kampus.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. Cara Kerja Section --}}
    <section id="cara-kerja" class="scroll-mt-20 bg-white dark:bg-[#131A2A] px-5 py-16 sm:py-20 lg:px-8 border-t border-slate-100 dark:border-slate-800">
        <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-[.85fr_1.15fr] lg:items-center">
            <div data-animate>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#339AF0]/10 px-3 py-1 text-xs font-bold text-[#339AF0] dark:text-[#74C0FC]">
                    <span>⚡</span> <span data-i18n="how_badge">3 Langkah Mudah</span>
                </div>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl" data-i18n="how_title">
                    Dari Gagasan Hingga Panggung Acara.
                </h2>
                <p class="mt-3 text-base leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="how_desc">
                    Alur kemitraan dibuat ringkas agar panitia kegiatan bisa lebih fokus pada eksekusi konten acara terbaik mereka.
                </p>
                <div class="mt-6">
                    <a href="{{ auth()->check() ? route($dashboardRoute) : route('register') }}" class="primary-button text-sm" data-i18n="how_btn">
                        {{ auth()->check() ? 'Buka Workspace Kamu' : 'Daftarkan Ormawa Sekarang' }}
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="space-y-4">
                <article class="flex gap-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-5 shadow-sm transition hover:shadow-md" data-animate>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#6C63FF]/10 text-base font-bold text-[#6C63FF] dark:text-[#A5A0FF]">
                        01
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-slate-100" data-i18n="step_1_title">Daftar & Verifikasi Email</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="step_1_desc">
                            Buat akun organisasi menggunakan email resmi kegiatan. Verifikasi email dilakukan untuk menjaga validitas ormawa.
                        </p>
                    </div>
                </article>

                <article class="flex gap-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-5 shadow-sm transition hover:shadow-md" data-animate>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#339AF0]/10 text-base font-bold text-[#339AF0] dark:text-[#74C0FC]">
                        02
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-slate-100" data-i18n="step_2_title">Unggah Kebutuhan Sponsorship</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="step_2_desc">
                            Cantumkan deskripsi acara, target sasaran peserta, paket sponsor (Platinum, Gold, Silver), dan batas waktu pengajuan.
                        </p>
                    </div>
                </article>

                <article class="flex gap-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-5 shadow-sm transition hover:shadow-md" data-animate>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#51CF66]/10 text-base font-bold text-[#51CF66] dark:text-[#69DB7C]">
                        03
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-800 dark:text-slate-100" data-i18n="step_3_title">Persetujuan & Realisasi Kemitraan</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="step_3_desc">
                            Terima notifikasi persetujuan dari mitra sponsor, sepakati MoU, dan unduh laporan resmi untuk transparansi pendanaan.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 4. Untuk Siapa Section --}}
    <section id="untuk-siapa" class="scroll-mt-20 px-5 py-16 sm:py-20 lg:px-8 bg-[#FAFBFF] dark:bg-[#0B0F19] border-t border-slate-100 dark:border-slate-800">
        <div class="mx-auto max-w-7xl">
            <div class="mx-auto max-w-2xl text-center" data-animate>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#51CF66]/10 px-3 py-1 text-xs font-bold text-[#51CF66] dark:text-[#69DB7C]">
                    <span>👥</span> <span data-i18n="target_badge">Target Pengguna</span>
                </div>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl" data-i18n="target_title">
                    Dua Pihak, Satu Frekuensi.
                </h2>
                <p class="mt-3 text-base text-slate-500 dark:text-slate-400" data-i18n="target_desc">
                    Sistem dirancang dengan antarmuka khusus yang memenuhi kebutuhan masing-masing pengguna.
                </p>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2" data-animate>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#131A2A] p-7 shadow-sm">
                    <div class="inline-flex rounded-xl bg-[#6C63FF]/10 p-3 text-2xl">🎓</div>
                    <h3 class="mt-4 text-xl font-bold text-slate-800 dark:text-slate-100" data-i18n="target_ormawa_title">Untuk Organisasi Mahasiswa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="target_ormawa_desc">
                        BEM, Himpunan Mahasiswa (Hima), Unit Kegiatan Mahasiswa (UKM), maupun kepanitiaan ad-hoc yang ingin memperluas jangkauan mitra pendukung acara kampus.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_ormawa_1">Manajemen proposal yang terpusat</span></li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_ormawa_2">Notifikasi instan saat mitra merespons</span></li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_ormawa_3">Laporan pertanggungjawaban rapi otomatis</span></li>
                    </ul>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-[#131A2A] p-7 shadow-sm">
                    <div class="inline-flex rounded-xl bg-[#339AF0]/10 p-3 text-2xl">💼</div>
                    <h3 class="mt-4 text-xl font-bold text-slate-800 dark:text-slate-100" data-i18n="target_sponsor_title">Untuk Mitra Industri & Sponsor</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400" data-i18n="target_sponsor_desc">
                        Brand, startup, korporasi, hingga UMKM yang ingin berinvestasi dalam branding generasi muda dan menyasar demografi mahasiswa berpotensi.
                    </p>
                    <ul class="mt-5 space-y-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_sponsor_1">Akses kurasi kegiatan kampus terverifikasi</span></li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_sponsor_2">Analisis benefit & target audiens jelas</span></li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> <span data-i18n="target_sponsor_3">Dashboard kemitraan & laporan terdokumentasi</span></li>
                    </ul>
                </div>
            </div>

            {{-- CTA Box --}}
            <div class="mt-14 overflow-hidden rounded-3xl bg-gradient-to-r from-[#6C63FF] to-[#339AF0] p-8 text-white sm:p-12 shadow-xl" data-animate>
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div class="max-w-xl">
                        <p class="text-xs font-bold uppercase tracking-wider text-white/80" data-i18n="cta_badge">Siap Wujudkan Kegiatan Impian?</p>
                        <h2 class="mt-2 text-2xl font-black sm:text-3xl lg:text-4xl" data-i18n="cta_title">
                            Bergabung Bersama Ratusan Ormawa Lainnya.
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-white/90" data-i18n="cta_desc">
                            Daftar sekarang secara gratis dan mulai terhubung dengan mitra sponsor idaman acaramu.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ auth()->check() ? route($dashboardRoute) : route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-[#6C63FF] shadow-lg transition hover:bg-slate-50 hover:scale-105" data-i18n="cta_btn">
                            {{ auth()->check() ? 'Buka Dashboard' : 'Daftar Gratis Sekarang' }}
                            <span aria-hidden="true" class="ml-2">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

{{-- Footer (S&K is placed here at the bottom) --}}
<footer class="border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-[#131A2A] px-5 py-10 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 sm:flex-row">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-7 w-auto object-contain dark:hidden">
            <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="h-7 w-auto object-contain hidden dark:block">
        </a>
        <div class="flex flex-wrap items-center justify-center gap-6 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="#tentang" class="hover:text-[#6C63FF] transition" data-i18n="nav_about">Tentang Kami</a>
            <a href="#fitur" class="hover:text-[#6C63FF] transition" data-i18n="nav_features">Fitur</a>
            <a href="#cara-kerja" class="hover:text-[#6C63FF] transition" data-i18n="nav_how_it_works">Cara Kerja</a>
            <a href="#untuk-siapa" class="hover:text-[#6C63FF] transition" data-i18n="nav_audience">Untuk Siapa</a>
            <button type="button" onclick="document.getElementById('sk-landing-modal').showModal()" class="hover:text-[#6C63FF] transition font-bold text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="footer_terms">
                Syarat & Ketentuan (S&K)
            </button>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400">© {{ date('Y') }} CollabSpace · <span data-i18n="footer_tagline">Ruang Kolaborasi Mahasiswa</span></p>
    </div>
</footer>

{{-- S&K Modal on Landing Page (At the bottom of the page) --}}
<dialog id="sk-landing-modal" class="w-full max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="text-base">📜</span>
            <h2 class="font-bold text-slate-800 dark:text-slate-100 text-base" data-i18n="modal_terms_title">Syarat & Ketentuan Layanan</h2>
        </div>
        <button type="button" onclick="document.getElementById('sk-landing-modal').close()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="px-6 py-5 max-h-[60vh] overflow-y-auto text-xs text-slate-600 dark:text-slate-300 leading-relaxed space-y-3.5">
        <div>
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm" data-i18n="terms_1_title">1. Ketentuan Umum</h3>
            <p class="mt-1" data-i18n="terms_1_desc">CollabSpace adalah platform digital yang memfasilitasi pengajuan, peninjauan, dan pengelolaan sponsorship antara organisasi mahasiswa terdaftar dan mitra sponsor.</p>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm" data-i18n="terms_2_title">2. Pendaftaran Akun & Verifikasi Email</h3>
            <p class="mt-1" data-i18n="terms_2_desc">Setiap organisasi mahasiswa diwajibkan mendaftarkan akun menggunakan identitas penanggung jawab yang sah dan melakukan verifikasi email aktif guna menjaga keamanan platform.</p>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm" data-i18n="terms_3_title">3. Keabsahan Proposal Kegiatan</h3>
            <p class="mt-1" data-i18n="terms_3_desc">Organisasi mahasiswa menjamin bahwa seluruh dokumen, anggaran, dan materi kegiatan yang diunggah adalah asli, disetujui pihak kampus/fakultas, dan tidak melanggar hukum.</p>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm" data-i18n="terms_4_title">4. Hak & Kewajiban Mitra Sponsor</h3>
            <p class="mt-1" data-i18n="terms_4_desc">Mitra sponsor berhak meninjau, menyetujui, atau menolak pengajuan sponsorship sesuai kebijakan internal. Kemitraan yang telah disepakati wajib dihormati kedua belah pihak.</p>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm" data-i18n="terms_5_title">5. Privasi & Keamanan Data</h3>
            <p class="mt-1" data-i18n="terms_5_desc">CollabSpace berkomitmen melindungi data pribadi pengguna. Informasi kontak hanya dibagikan kepada pihak kemitraan yang relevan untuk kebutuhan koordinasi kegiatan.</p>
        </div>
    </div>
    <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4">
        <button type="button" onclick="document.getElementById('sk-landing-modal').close()" class="primary-button w-full text-xs py-2.5" data-i18n="modal_terms_btn">
            Saya Mengerti & Setuju
        </button>
    </div>
</dialog>

<script>
    function toggleLandingMenu() {
        const menu = document.getElementById('landing-mobile-menu');
        menu.classList.toggle('hidden');
    }

    // Theme Toggle Functionality
    function updateLandingThemeIcons() {
        const isDark = document.documentElement.classList.contains('dark');
        const sunIcon = document.getElementById('theme-icon-sun');
        const moonIcon = document.getElementById('theme-icon-moon');
        if (sunIcon && moonIcon) {
            if (isDark) {
                sunIcon.classList.remove('hidden');
                sunIcon.classList.add('block');
                moonIcon.classList.remove('block');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.remove('block');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
                moonIcon.classList.add('block');
            }
        }
    }

    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('collab_theme', isDark ? 'dark' : 'light');
        updateLandingThemeIcons();
    }

    // Bilingual Translation Dictionary (ID / EN)
    const landingTranslations = {
        id: {
            nav_about: 'Tentang Kami',
            nav_features: 'Fitur',
            nav_how_it_works: 'Cara Kerja',
            nav_audience: 'Untuk Siapa',
            btn_dashboard: 'Masuk',
            btn_register: 'Daftar Ormawa ✨',
            hero_badge: 'Platform Sponsorship Mahasiswa Terdepan',
            hero_title_1: 'Bikin Acara Kampus Makin Nyata bareng',
            hero_title_2: 'Mitra Terbaik.',
            hero_desc: 'CollabSpace adalah ruang kolaborasi praktis untuk organisasi mahasiswa (Ormawa) dan sponsor industri. Ajukan proposal, pantau persetujuan, dan kelola pendanaan tanpa drama.',
            hero_btn_main: 'Mulai Daftarkan Ormawa',
            hero_btn_secondary: 'Pelajari Tentang Kami',
            badge_free: '100% Gratis untuk Ormawa',
            badge_verified: 'Verifikasi Akun Terpercaya',
            badge_notif: 'Notifikasi Real-time',
            preview_title: 'Ruang Kolaborasi Ormawa',
            preview_status: 'Proposal Disetujui ✓',
            preview_campaign_badge: 'KEMITRAAN AKTIF',
            preview_package: 'Paket Sponsorship Platinum & Media Partner',
            preview_target_label: 'Target Dana Terpenuhi',
            preview_metric_1: 'Proposal Terkirim',
            preview_metric_1_sub: '8 telah disetujui',
            preview_metric_2: 'Mitra Terhubung',
            preview_metric_2_sub: 'Aktif berdiskusi',
            eco_title: 'Ekosistem Saling Mendukung Antar Sivitas & Industri',
            eco_stat_1: 'Organisasi Mahasiswa',
            eco_stat_2: 'Mitra Sponsor & Industri',
            eco_stat_3: 'Proses Terarah & Transparan',
            about_badge: 'Tentang CollabSpace',
            about_title: 'Lahir Dari Keresahan Mahasiswa, Dibangun Untuk Kemajuan Bersama.',
            about_desc: 'Setiap panitia kampus pasti pernah merasakan lelahnya mengirim puluhan proposal fisik tanpa kepastian kabar. CollabSpace hadir untuk merombak tradisi sponsorship konvensional menjadi ekosistem digital yang transparan, terukur, dan saling menguntungkan.',
            about_card_1_title: 'Misi Kami',
            about_card_1_desc: 'Menjembatani organisasi mahasiswa dan mitra perusahaan agar proses sponsorship berjalan cepat, transparan, dan dapat dipertanggungjawabkan.',
            about_card_2_title: 'Visi Kami',
            about_card_2_desc: 'Menjadi standar utama platform sponsorship dan kemitraan kegiatan mahasiswa nomor 1 di seluruh perguruan tinggi Indonesia.',
            about_card_3_title: 'Nilai Mahasiswa',
            about_card_3_desc: 'Integritas, kolaborasi terbuka, dan dorongan tak terbatas bagi generasi muda untuk menciptakan karya berdampak nyata bagi masyarakat.',
            features_badge: 'Fitur Andalan',
            features_title: 'Semua Kebutuhan Sponsorship Jadi Lebih Ringan.',
            features_desc: 'Dirancang spesifik buat kultur mahasiswa zaman now yang serba cepat, praktis, dan anti-ribet.',
            feat_1_title: 'Kirim Proposal Digital',
            feat_1_desc: 'Nggak perlu cetak berlembar-lembar kertas lagi. Unggah berkas proposal & rincian kegiatan ke sistem dalam hitungan detik.',
            feat_2_title: 'Notifikasi Persetujuan Real-time',
            feat_2_desc: 'Setiap perubahan status dari pengajuan hingga persetujuan mitra langsung dikabarkan ke dashboard tanpa harus nunggu kabar lama.',
            feat_3_title: 'Laporan & Export Dokumen',
            feat_3_desc: 'Unduh ringkasan snapshot ke format PDF dan Excel untuk keperluan LPJ (Laporan Pertanggungjawaban) kemahasiswaan kampus.',
            how_badge: '3 Langkah Mudah',
            how_title: 'Dari Gagasan Hingga Panggung Acara.',
            how_desc: 'Alur kemitraan dibuat ringkas agar panitia kegiatan bisa lebih fokus pada eksekusi konten acara terbaik mereka.',
            how_btn: 'Daftarkan Ormawa Sekarang',
            step_1_title: 'Daftar & Verifikasi Email',
            step_1_desc: 'Buat akun organisasi menggunakan email resmi kegiatan. Verifikasi email dilakukan untuk menjaga validitas ormawa.',
            step_2_title: 'Unggah Kebutuhan Sponsorship',
            step_2_desc: 'Cantumkan deskripsi acara, target sasaran peserta, paket sponsor (Platinum, Gold, Silver), dan batas waktu pengajuan.',
            step_3_title: 'Persetujuan & Realisasi Kemitraan',
            step_3_desc: 'Terima notifikasi persetujuan dari mitra sponsor, sepakati MoU, dan unduh laporan resmi untuk transparansi pendanaan.',
            target_badge: 'Target Pengguna',
            target_title: 'Dua Pihak, Satu Frekuensi.',
            target_desc: 'Sistem dirancang dengan antarmuka khusus yang memenuhi kebutuhan masing-masing pengguna.',
            target_ormawa_title: 'Untuk Organisasi Mahasiswa',
            target_ormawa_desc: 'BEM, Himpunan Mahasiswa (Hima), Unit Kegiatan Mahasiswa (UKM), maupun kepanitiaan ad-hoc yang ingin memperluas jangkauan mitra pendukung acara kampus.',
            target_ormawa_1: 'Manajemen proposal yang terpusat',
            target_ormawa_2: 'Notifikasi instan saat mitra merespons',
            target_ormawa_3: 'Laporan pertanggungjawaban rapi otomatis',
            target_sponsor_title: 'Untuk Mitra Industri & Sponsor',
            target_sponsor_desc: 'Brand, startup, korporasi, hingga UMKM yang ingin berinvestasi dalam branding generasi muda dan menyasar demografi mahasiswa berpotensi.',
            target_sponsor_1: 'Akses kurasi kegiatan kampus terverifikasi',
            target_sponsor_2: 'Analisis benefit & target audiens jelas',
            target_sponsor_3: 'Dashboard kemitraan & laporan terdokumentasi',
            cta_badge: 'Siap Wujudkan Kegiatan Impian?',
            cta_title: 'Bergabung Bersama Ratusan Ormawa Lainnya.',
            cta_desc: 'Daftar sekarang secara gratis dan mulai terhubung dengan mitra sponsor idaman acaramu.',
            cta_btn: 'Daftar Gratis Sekarang',
            footer_terms: 'Syarat & Ketentuan (S&K)',
            footer_tagline: 'Ruang Kolaborasi Mahasiswa',
            modal_terms_title: 'Syarat & Ketentuan Layanan',
            terms_1_title: '1. Ketentuan Umum',
            terms_1_desc: 'CollabSpace adalah platform digital yang memfasilitasi pengajuan, peninjauan, dan pengelolaan sponsorship antara organisasi mahasiswa terdaftar dan mitra sponsor.',
            terms_2_title: '2. Pendaftaran Akun & Verifikasi Email',
            terms_2_desc: 'Setiap organisasi mahasiswa diwajibkan mendaftarkan akun menggunakan identitas penanggung jawab yang sah dan melakukan verifikasi email aktif guna menjaga keamanan platform.',
            terms_3_title: '3. Keabsahan Proposal Kegiatan',
            terms_3_desc: 'Organisasi mahasiswa menjamin bahwa seluruh dokumen, anggaran, dan materi kegiatan yang diunggah adalah asli, disetujui pihak kampus/fakultas, dan tidak melanggar hukum.',
            terms_4_title: '4. Hak & Kewajiban Mitra Sponsor',
            terms_4_desc: 'Mitra sponsor berhak meninjau, menyetujui, atau menolak pengajuan sponsorship sesuai kebijakan internal. Kemitraan yang telah disepakati wajib dihormati kedua belah pihak.',
            terms_5_title: '5. Privasi & Keamanan Data',
            terms_5_desc: 'CollabSpace berkomitmen melindungi data pribadi pengguna. Informasi kontak hanya dibagikan kepada pihak kemitraan yang relevan untuk kebutuhan koordinasi kegiatan.',
            modal_terms_btn: 'Saya Mengerti & Setuju'
        },
        en: {
            nav_about: 'About Us',
            nav_features: 'Features',
            nav_how_it_works: 'How It Works',
            nav_audience: 'For Whom',
            btn_dashboard: 'Sign In',
            btn_register: 'Register Ormawa ✨',
            hero_badge: 'Leading Student Sponsorship Platform',
            hero_title_1: 'Make Campus Events Happen with',
            hero_title_2: 'The Best Partners.',
            hero_desc: 'CollabSpace is a practical collaboration workspace for student organizations (Ormawa) and industry sponsors. Submit proposals, track approvals, and manage funding without hassle.',
            hero_btn_main: 'Register Your Ormawa',
            hero_btn_secondary: 'Learn About Us',
            badge_free: '100% Free for Students',
            badge_verified: 'Verified Trusted Accounts',
            badge_notif: 'Real-time Notifications',
            preview_title: 'Student Org Workspace',
            preview_status: 'Proposal Approved ✓',
            preview_campaign_badge: 'ACTIVE PARTNERSHIP',
            preview_package: 'Platinum Sponsorship & Media Partner Package',
            preview_target_label: 'Target Funds Raised',
            preview_metric_1: 'Proposals Sent',
            preview_metric_1_sub: '8 approved',
            preview_metric_2: 'Connected Partners',
            preview_metric_2_sub: 'Actively discussing',
            eco_title: 'Mutual Ecosystem Between Academia & Industry',
            eco_stat_1: 'Student Organizations',
            eco_stat_2: 'Sponsors & Industry Partners',
            eco_stat_3: 'Transparent & Guided Process',
            about_badge: 'About CollabSpace',
            about_title: 'Born From Student Struggles, Built For Shared Progress.',
            about_desc: 'Every campus committee has felt the fatigue of sending dozens of physical proposals with no certainty. CollabSpace revamps conventional sponsorship into a transparent, measurable, and win-win digital ecosystem.',
            about_card_1_title: 'Our Mission',
            about_card_1_desc: 'Bridge student organizations and corporate partners so sponsorship workflows run quickly, transparently, and accountably.',
            about_card_2_title: 'Our Vision',
            about_card_2_desc: 'Become the #1 standard sponsorship and campus partnership platform across all universities in Indonesia.',
            about_card_3_title: 'Student Values',
            about_card_3_desc: 'Integrity, open collaboration, and endless drive for youth to create meaningful, real-world impact.',
            features_badge: 'Key Features',
            features_title: 'All Sponsorship Needs Made Lighter.',
            features_desc: 'Specifically designed for today’s fast-paced, practical, hassle-free student culture.',
            feat_1_title: 'Digital Proposal Submission',
            feat_1_desc: 'No more printing reams of paper. Upload event proposals & budgets into the system in seconds.',
            feat_2_title: 'Real-time Approval Alerts',
            feat_2_desc: 'Every status change from submission to partner approval is immediately delivered to your dashboard.',
            feat_3_title: 'Reports & Document Export',
            feat_3_desc: 'Download snapshot summaries in PDF and Excel format for your official campus accountability reports (LPJ).',
            how_badge: '3 Easy Steps',
            how_title: 'From Great Ideas to the Main Stage.',
            how_desc: 'The partnership pipeline is streamlined so committees can focus more on executing exceptional events.',
            how_btn: 'Register Ormawa Now',
            step_1_title: 'Register & Verify Email',
            step_1_desc: 'Create an organization account using your official event email. Email verification keeps our community trustworthy.',
            step_2_title: 'Post Sponsorship Needs',
            step_2_desc: 'List event details, audience targets, sponsor tiers (Platinum, Gold, Silver), and submission deadlines.',
            step_3_title: 'Approval & Partnership Launch',
            step_3_desc: 'Receive partner approvals, agree on MoUs, and download official reports for complete financial transparency.',
            target_badge: 'Target Audience',
            target_title: 'Two Parties, One Frequency.',
            target_desc: 'Designed with tailored interfaces to meet the distinct needs of each user group.',
            target_ormawa_title: 'For Student Organizations',
            target_ormawa_desc: 'Student councils (BEM), departmental associations (Hima), extracurricular clubs (UKM), and ad-hoc committees.',
            target_ormawa_1: 'Centralized proposal management',
            target_ormawa_2: 'Instant notifications when sponsors reply',
            target_ormawa_3: 'Automatic clean accountability reports',
            target_sponsor_title: 'For Industry Partners & Sponsors',
            target_sponsor_desc: 'Brands, startups, corporations, and SMEs eager to invest in youth branding and reach high-potential student demographics.',
            target_sponsor_1: 'Access curated, verified campus events',
            target_sponsor_2: 'Clear audience insights & deliverable packages',
            target_sponsor_3: 'Documented partnership dashboard & reports',
            cta_badge: 'Ready to Bring Your Event to Life?',
            cta_title: 'Join Hundreds of Other Student Orgs.',
            cta_desc: 'Sign up now for free and start connecting with ideal sponsors for your campus event.',
            cta_btn: 'Sign Up for Free Now',
            footer_terms: 'Terms & Conditions (T&C)',
            footer_tagline: 'Student Collaboration Workspace',
            modal_terms_title: 'Terms & Conditions of Service',
            terms_1_title: '1. General Terms',
            terms_1_desc: 'CollabSpace is a digital platform facilitating sponsorship submission, review, and management between registered student organizations and partner sponsors.',
            terms_2_title: '2. Registration & Email Verification',
            terms_2_desc: 'Each student organization is required to register with valid representative credentials and verify their email to safeguard platform integrity.',
            terms_3_title: '3. Proposal Authenticity',
            terms_3_desc: 'Student organizations warrant that all uploaded documents, budgets, and materials are authentic, faculty-approved, and compliant with laws.',
            terms_4_title: '4. Sponsor Rights & Obligations',
            terms_4_desc: 'Sponsors reserve the right to review, approve, or decline proposals based on internal guidelines. Agreed partnerships must be honored by both parties.',
            terms_5_title: '5. Privacy & Data Security',
            terms_5_desc: 'CollabSpace is committed to protecting user data. Contact details are only shared with relevant partners strictly for event coordination purposes.',
            modal_terms_btn: 'I Understand & Agree'
        }
    };

    function setLandingLanguage(lang) {
        localStorage.setItem('collab_lang', lang);
        const btnId = document.getElementById('lang-btn-id');
        const btnEn = document.getElementById('lang-btn-en');
        if (btnId && btnEn) {
            if (lang === 'en') {
                btnEn.classList.add('active');
                btnId.classList.remove('active');
            } else {
                btnId.classList.add('active');
                btnEn.classList.remove('active');
            }
        }

        const dict = landingTranslations[lang] || landingTranslations.id;
        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            if (dict[key]) {
                el.textContent = dict[key];
            }
        });
    }

    // Initialize Theme and Language on Load
    document.addEventListener('DOMContentLoaded', function() {
        updateLandingThemeIcons();
        const savedLang = localStorage.getItem('collab_lang') || 'id';
        setLandingLanguage(savedLang);
    });
</script>
@endsection
