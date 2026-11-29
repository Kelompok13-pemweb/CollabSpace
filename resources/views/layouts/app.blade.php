<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title @hasSection('titleKey') data-i18n="@yield('titleKey')" @endif>@yield('title', 'Dashboard') · CollabSpace</title>
    
    {{-- Favicon with cache buster --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">

    {{-- Dark Mode & Theme Initialization Script to prevent flicker (Defaults to light mode) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('collab_theme');
            const savedLanguage = localStorage.getItem('collab_lang') || 'id';
            document.documentElement.lang = savedLanguage;
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}" defer></script>
    @stack('styles')
</head>

<body class="min-h-screen bg-[#FAFBFF] dark:bg-[#0B0F19] text-[#2D3436] dark:text-[#F8FAFC] antialiased">
    {{-- Mobile sidebar backdrop --}}
    <div id="sidebar-overlay" class="mobile-sidebar-overlay lg:hidden" onclick="toggleMobileSidebar()"></div>

    {{-- Mobile sidebar drawer --}}
    <div id="mobile-sidebar" class="mobile-sidebar lg:hidden">
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                <a href="{{ route(auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard')) }}"
                    class="flex items-center gap-2">
                    <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 max-w-[160px] w-auto object-contain dark:hidden">
                    <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="h-8 max-w-[160px] w-auto object-contain hidden dark:block">
                </a>
                <button onclick="toggleMobileSidebar()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto sidebar-scroll px-4 py-4">
                @includeWhen(auth()->user()->hasRole('super_admin'), 'layouts.partials.sidebar-admin')
                @includeWhen(auth()->user()->hasRole('ormawa'), 'layouts.partials.sidebar-ormawa')
                @includeWhen(auth()->user()->hasRole('sponsor'), 'layouts.partials.sidebar-sponsor')
            </div>
            <div class="border-t border-slate-100 dark:border-slate-800 p-4 shrink-0">
                <div class="rounded-xl bg-gradient-to-br from-[#f1f0ff] to-[#e8f4ff] dark:from-slate-800 dark:to-slate-900 p-3.5">
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">
                        <x-ui-icon name="rocket" class="h-4 w-4" />
                        <span data-i18n="sidebar_badge">Ruang Kolaborasi</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-relaxed" data-i18n="sidebar_tip">
                        Hubungkan ide mahasiswa dengan dukungan mitra terbaik.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="min-h-screen lg:flex">
        {{-- Desktop sidebar - Fixed position, independent scrollable content --}}
        <aside class="hidden w-[260px] shrink-0 border-r border-slate-100 dark:border-slate-800 bg-white dark:bg-[#131A2A] lg:flex lg:flex-col fixed top-0 left-0 bottom-0 z-30">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                <a href="{{ route(auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard')) }}"
                    class="flex items-center gap-2.5">
                    <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 max-w-[170px] w-auto object-contain dark:hidden">
                    <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="h-8 max-w-[170px] w-auto object-contain hidden dark:block">
                </a>
            </div>
            <div class="flex-1 overflow-y-auto sidebar-scroll px-4 py-4">
                @includeWhen(auth()->user()->hasRole('super_admin'), 'layouts.partials.sidebar-admin')
                @includeWhen(auth()->user()->hasRole('ormawa'), 'layouts.partials.sidebar-ormawa')
                @includeWhen(auth()->user()->hasRole('sponsor'), 'layouts.partials.sidebar-sponsor')
            </div>
            <div class="border-t border-slate-100 dark:border-slate-800 p-4 shrink-0">
                <div class="rounded-xl bg-gradient-to-br from-[#f1f0ff] to-[#e8f4ff] dark:from-slate-800 dark:to-slate-900 p-3.5">
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">
                        <x-ui-icon name="light-bulb" class="h-4 w-4" />
                        <span data-i18n="sidebar_badge">Tips Mahasiswa</span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-relaxed" data-i18n="sidebar_tip">
                        Kelola pengajuan sponsorship & kemitraan dengan transparan.
                    </p>
                </div>
            </div>
        </aside>

        {{-- Main content container --}}
        <div class="min-w-0 flex-1 lg:ml-[260px]">
            {{-- Header CMS style (Tanggal & Role removed per user request) --}}
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-100 dark:border-slate-800 bg-white/90 dark:bg-[#131A2A]/90 backdrop-blur-md px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    {{-- Mobile menu button --}}
                    <button onclick="toggleMobileSidebar()" class="rounded-lg p-2 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition lg:hidden" aria-label="Menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <h1 class="text-base font-bold text-slate-800 dark:text-slate-100" @hasSection('titleKey') data-i18n="@yield('titleKey')" @endif>@yield('title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    {{-- Language Selector Toggle (ID / EN) --}}
                    <div class="toggle-pill">
                        <button type="button" onclick="setAppLanguage('id')" id="lang-btn-id" class="toggle-pill-btn active">ID</button>
                        <button type="button" onclick="setAppLanguage('en')" id="lang-btn-en" class="toggle-pill-btn">EN</button>
                    </div>

                    {{-- Dark / Light Mode Toggle --}}
                    <button type="button" onclick="toggleTheme()" class="rounded-xl p-2 text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Toggle theme">
                        {{-- Sun Icon for Dark Mode --}}
                        <svg id="theme-icon-sun" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        {{-- Moon Icon for Light Mode --}}
                        <svg id="theme-icon-moon" class="h-5 w-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                    </button>

                    {{-- Notification Popover --}}
                    <div class="relative">
                        <button id="notif-toggle" onclick="toggleNotif()" class="relative rounded-xl p-2 text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition" aria-label="Notifikasi">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if(auth()->user()->unreadNotifications()->exists())
                                <span id="notif-badge" class="absolute -top-0.5 -right-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-[#FF6B6B] text-[10px] font-bold text-white shadow-sm">{{ auth()->user()->unreadNotifications()->count() }}</span>
                            @endif
                        </button>
                        <div id="notif-dropdown" class="notif-dropdown">
                            <div class="sticky top-0 bg-white dark:bg-[#131A2A] border-b border-slate-100 dark:border-slate-800 px-4 py-3 rounded-t-xl flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100" data-i18n="notif_title">Pemberitahuan</p>
                                    <span class="rounded-full bg-[#6C63FF]/10 px-2 py-0.5 text-[10px] font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">{{ auth()->user()->unreadNotifications()->count() }} baru</span>
                                </div>
                                @if(auth()->user()->unreadNotifications()->exists())
                                    <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="text-xs text-[#6C63FF] dark:text-[#A5A0FF] hover:underline font-medium" data-i18n="notif_mark_read">Tandai dibaca</button></form>
                                @endif
                            </div>
                            <div id="notif-list" class="divide-y divide-slate-50 dark:divide-slate-800">
                                @forelse(auth()->user()->notifications()->latest()->limit(6)->get() as $notification)
                                    <a href="{{ $notification->data['url'] ?? route('home') }}" class="notif-item flex items-start gap-3 p-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/50 {{ $notification->read_at ? 'opacity-70' : '' }}">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#6C63FF]/10 text-[#6C63FF]"><x-ui-icon :name="$notification->data['icon'] ?? 'bell'" class="h-4 w-4" /></span>
                                        <span class="min-w-0 flex-1"><span class="flex items-center justify-between gap-2"><span class="text-xs font-semibold text-slate-800 dark:text-slate-100">{{ $notification->data['title'] ?? 'Pemberitahuan' }}</span><time class="shrink-0 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</time></span><span class="mt-1 block text-[11px] text-slate-500 dark:text-slate-400">{{ $notification->data['message'] ?? '' }}</span></span>
                                    </a>
                                @empty
                                    <p class="px-4 py-8 text-center text-xs text-slate-500">Belum ada pemberitahuan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- User Profile Menu --}}
                    <div class="relative">
                        <button id="profile-toggle" onclick="toggleProfile()" class="flex items-center gap-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-[#131A2A] px-2.5 py-1.5 shadow-sm hover:border-[#6C63FF]/30 transition">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#6C63FF] to-[#339AF0] text-xs font-bold text-white shadow-sm">
                                {{ str(auth()->user()->name)->substr(0, 1)->upper() }}
                            </div>
                            <div class="hidden text-left sm:block">
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-tight">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-400 dark:text-slate-500">{{ auth()->user()->email }}</p>
                            </div>
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="profile-dropdown" class="profile-dropdown absolute right-0 top-full mt-2 w-64 rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-[#131A2A] shadow-xl z-50 divide-y divide-slate-100 dark:divide-slate-800">
                            <div class="p-3">
                                <p class="text-xs text-slate-400 dark:text-slate-500 font-medium" data-i18n="logged_in_as">Masuk sebagai</p>
                                <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</p>
                                <div class="mt-2">
                                    <span class="inline-flex items-center rounded-full bg-[#6C63FF]/10 px-2 py-0.5 text-[10px] font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">
                                        {{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-1.5 space-y-0.5">
                                <button type="button" onclick="openProfileModal()" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span data-i18n="edit_profile">Edit Profil</span>
                                </button>
                                <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    <span data-i18n="nav_home">Halaman Utama</span>
                                </a>
                            </div>
                            <div class="p-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        <span data-i18n="logout">Keluar Akun</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main page content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                @if (session('status'))
                    <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 dark:bg-emerald-950/50 dark:border-emerald-900 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-300">
                        <svg class="h-5 w-5 shrink-0 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('status') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 dark:bg-rose-950/50 dark:border-rose-900 p-4 text-xs text-rose-700 dark:text-rose-300">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @include('sweetalert::alert')
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Edit Profile Modal --}}
    <dialog id="profile-modal" class="app-dialog w-[calc(100%-2rem)] max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
        <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#6C63FF]/10 text-[#6C63FF] dark:text-[#A5A0FF]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-base font-bold text-slate-800 dark:text-slate-100" data-i18n="edit_profile_title">Edit Profil Kamu</h2>
            </div>
            <button type="button" onclick="closeProfileModal()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="profile_name" class="field-label" data-i18n="profile_label_name">Nama Lengkap / Nama Organisasi</label>
                <input id="profile_name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required class="field-input">
            </div>
            <div>
                <label for="profile_email" class="field-label" data-i18n="profile_label_email">Email Akun</label>
                <input id="profile_email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required class="field-input">
            </div>
            <div class="border-t border-slate-100 dark:border-slate-800 pt-4">
                <p class="text-xs font-semibold text-slate-700 dark:text-slate-300" data-i18n="profile_change_password">Ubah Kata Sandi (Opsional)</p>
                <p class="text-[11px] text-slate-400 mt-0.5 mb-3" data-i18n="profile_password_note">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                <div class="space-y-3">
                    <div>
                        <label for="profile_password" class="field-label" data-i18n="profile_new_password">Kata Sandi Baru</label>
                        <input id="profile_password" name="password" type="password" class="field-input" placeholder="Minimal 10 karakter">
                    </div>
                    <div>
                        <label for="profile_password_confirmation" class="field-label" data-i18n="profile_confirm_password">Konfirmasi Kata Sandi Baru</label>
                        <input id="profile_password_confirmation" name="password_confirmation" type="password" class="field-input" placeholder="Ulangi kata sandi baru">
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeProfileModal()" class="rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition" data-i18n="cancel">
                    Batal
                </button>
                <button type="submit" class="primary-button text-xs px-5 py-2.5" data-i18n="save_changes">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </dialog>

    @stack('scripts')
    <script>
        function toggleMobileSidebar() {
            document.getElementById('mobile-sidebar').classList.toggle('active');
            document.getElementById('sidebar-overlay').classList.toggle('active');
        }
        function toggleNotif() {
            document.getElementById('notif-dropdown').classList.toggle('active');
            document.getElementById('profile-dropdown').classList.remove('active');
        }
        function toggleProfile() {
            document.getElementById('profile-dropdown').classList.toggle('active');
            document.getElementById('notif-dropdown').classList.remove('active');
        }
        function openProfileModal() {
            document.getElementById('profile-dropdown').classList.remove('active');
            document.getElementById('profile-modal').showModal();
        }
        function closeProfileModal() {
            document.getElementById('profile-modal').close();
        }
        // Theme Toggle Functionality
        function updateThemeIcons() {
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
            updateThemeIcons();
        }

        // Language Switcher Functionality
        const translations = {
            id: {
                sidebar_badge: 'Ruang Kolaborasi',
                sidebar_tip: 'Kelola pengajuan sponsorship & kemitraan dengan transparan.',
                notif_title: 'Pemberitahuan',
                notif_count: '2 Baru',
                notif_mark_read: 'Tandai dibaca',
                notif_status_approved: 'Disetujui',
                notif_status_submitted: 'Pengajuan',
                logged_in_as: 'Masuk sebagai',
                edit_profile: 'Edit Profil',
                nav_home: 'Halaman Utama',
                logout: 'Keluar Akun',
                edit_profile_title: 'Edit Profil Kamu',
                profile_label_name: 'Nama Lengkap / Nama Organisasi',
                profile_label_email: 'Email Akun',
                profile_change_password: 'Ubah Kata Sandi (Opsional)',
                profile_password_note: 'Kosongkan jika tidak ingin mengubah kata sandi.',
                profile_new_password: 'Kata Sandi Baru',
                profile_confirm_password: 'Konfirmasi Kata Sandi Baru',
                cancel: 'Batal',
                save_changes: 'Simpan Perubahan',
                activity_chart_title: 'Aktivitas kolaborasi',
                activity_chart_subtitle: 'Jumlah perubahan yang tercatat selama 7 hari terakhir',
                account_status: 'Status akun',
                account_access_summary: 'Status akses workspace kamu',
                email_verification: 'Verifikasi email',
                recent_activity: 'Aktivitas terbaru',
                workspace_updates: 'Pembaruan di workspace kamu',
                nav_admin: 'Admin', nav_ormawa: 'Ormawa', nav_sponsor: 'Sponsor', nav_dashboard: 'Ringkasan',
                nav_verification: 'Verifikasi organisasi', nav_reports: 'Dokumen LPJ/PoP', nav_audit: 'Audit trail',
                nav_event: 'Event', nav_campaign: 'Campaign', nav_publication: 'Publikasi', nav_sponsorship: 'Sponsorship',
                nav_invitations: 'Undangan', nav_partnerships: 'Kemitraan',
                status_active: 'Aktif', status_pending: 'Menunggu', status_suspended: 'Ditangguhkan', status_approved: 'Disetujui',
                status_rejected: 'Ditolak', status_agreed: 'Disepakati', status_ongoing: 'Berjalan', status_completed: 'Selesai',
                status_negotiating: 'Negosiasi', status_expired: 'Kedaluwarsa', status_draft: 'Draf',
                export_pdf: 'Ekspor ringkasan PDF', export_excel: 'Ekspor ringkasan Excel', activity_period: '7 hari',
                account_active_text: 'Akun dapat menggunakan fitur sesuai peran dan izin yang diberikan.', account_restricted_text: 'Beberapa fitur mungkin belum tersedia sampai status akun berubah.',
                email_verified: 'Terverifikasi', email_not_verified: 'Belum diverifikasi', activity_empty: 'Belum ada aktivitas', activity_empty_description: 'Riwayat perubahan akan tampil setelah aktivitas dicatat oleh sistem.',
                data_summary_title: 'Ringkasan data workspace', data_summary_description: 'Jumlah data saat ini. Pilih baris untuk membuka modul terkait.',
                data_verifications: 'Verifikasi organisasi menunggu', data_suspended_accounts: 'Akun ditangguhkan', data_published_campaigns: 'Campaign terbit', data_active_partnerships: 'Kemitraan aktif',
                data_events: 'Event terdaftar', data_draft_campaigns: 'Campaign draft', data_review_campaigns: 'Campaign menunggu tinjauan', data_sponsorship_requests: 'Pengajuan sponsorship',
                data_invitations_pending: 'Undangan menunggu respons', data_partnerships_complete: 'Kemitraan selesai', data_reports: 'Dokumen laporan',
                stat_users_active: 'Pengguna aktif', stat_users_active_trend: 'Akun dengan akses aktif',
                stat_verification_pending: 'Menunggu verifikasi', stat_verification_pending_trend: 'Perlu ditinjau admin',
                stat_campaigns_published: 'Campaign aktif', stat_campaigns_published_trend: 'Campaign terbit',
                stat_partnerships_active: 'Kemitraan berjalan', stat_partnerships_active_trend: 'Disepakati atau berlangsung',
                stat_campaigns: 'Campaign', stat_campaigns_trend: 'Semua status campaign',
                stat_invitations_pending: 'Proposal masuk', stat_invitations_pending_trend: 'Menunggu respons sponsor',
                stat_support_value: 'Nilai dukungan', stat_support_value_trend: 'Nilai terms kemitraan disepakati',
                stat_sponsor_invitations: 'Undangan perlu ditinjau', stat_sponsor_invitations_trend: 'Menunggu dan negosiasi',
                stat_partnerships_complete: 'Kemitraan selesai', stat_partnerships_complete_trend: 'Berstatus selesai',
                stat_reports: 'Dokumen laporan', stat_reports_trend: 'LPJ dan bukti promosi',
                admin_dashboard_heading: 'Ringkasan platform', admin_dashboard_description: 'Pantau kesehatan workspace, akses pengguna, dan aktivitas kolaborasi dari satu tempat.',
                ormawa_dashboard_heading: 'Ruang kolaborasi Anda', ormawa_dashboard_description: 'Kelola perjalanan organisasi menuju kemitraan yang berdampak.',
                sponsor_workspace: 'Workspace Sponsor', welcome: 'Selamat datang', sponsor_dashboard_description: 'Pantau undangan, kemitraan, dan laporan dari organisasi yang bekerja sama dengan Anda.',
                sponsor_account_description: 'Akses dan verifikasi untuk workspace ini.', sponsor_account_active: 'Akun dapat digunakan', sponsor_account_inactive: 'Akun belum aktif', sponsor_account_access: 'Akses fitur mengikuti status akun dan peran Sponsor.',
                latest_invitations: 'Undangan terbaru', latest_invitations_help: 'Perlu ditinjau atau sedang dinegosiasikan.', all_invitations: 'Semua undangan →', latest_partnerships: 'Kemitraan terbaru', latest_partnerships_help: 'Kesepakatan dan pelaksanaan kerja sama.', all_partnerships: 'Semua kemitraan →', sponsor_recent_activity_help: 'Perubahan yang tercatat pada akun Sponsor.',
                empty_invitations_title: 'Belum ada undangan', empty_invitations_description: 'Undangan sponsorship untuk email akun ini akan muncul di sini.', empty_partnerships_title: 'Belum ada kemitraan', empty_partnerships_description: 'Kemitraan tercatat setelah kedua pihak menyetujui terms yang sama.',
                form_event_label: 'Pilih Event *', form_event_placeholder: '-- Pilih Event --', form_campaign_title: 'Judul Campaign *', form_campaign_summary: 'Ringkasan Campaign', form_campaign_description: 'Deskripsi Lengkap', form_proposal_upload: 'Upload Proposal Sponsorship (PDF, maks 5 MB)', form_current_file: 'File saat ini:', form_preview: 'Pratinjau', form_download: 'Unduh',
                form_sponsor_needs: 'Kebutuhan Sponsor', form_sponsor_needs_help: 'Tambahkan kebutuhan dalam bentuk uang, barang, atau jasa.', form_add_need: '+ Item Kebutuhan', form_money: 'Uang', form_goods: 'Barang', form_service: 'Jasa', form_need_name: 'Nama kebutuhan *', form_amount: 'Nominal (Rp)', form_quantity: 'Jumlah', form_notes: 'Catatan', form_remove_row: 'Hapus',
                form_promo_benefits: 'Benefit Promosi Sponsor', form_promo_benefits_help: 'Cantumkan benefit yang ditawarkan Ormawa kepada sponsor.', form_add_benefit: '+ Benefit', form_benefit_tier: 'Kategori / Tier (opsional)', form_benefit_title: 'Judul benefit *', form_benefit_description: 'Keterangan benefit',
                campaign_create_title: 'Buat Campaign', campaign_create_help: 'Campaign baru akan tersimpan sebagai Draft dan dapat dilengkapi proposal PDF, kebutuhan, serta benefit.', campaign_edit_title: 'Edit Campaign', campaign_edit_help: 'Perbarui detail campaign:', form_cancel: 'Batal', form_save_draft: 'Simpan Draft', form_save_changes: 'Simpan Perubahan',
                sponsor_request_new_title: 'Request sponsorship baru', sponsor_request_back: '← Sponsorship', sponsor_request_eyebrow: 'OUTREACH / REQUEST BARU', sponsor_request_heading: 'Temukan titik temu.', sponsor_request_intro: 'Undangan selalu terkait dengan satu event dan satu alamat sponsor.', sponsor_request_errors: 'Periksa kembali data yang ditandai.', sponsor_request_campaign: 'Campaign terbit *', sponsor_request_pick_campaign: 'Pilih campaign', sponsor_request_company: 'Nama perusahaan *', sponsor_request_contact: 'Nama PIC', sponsor_request_email: 'Email PIC sponsor *', sponsor_request_deadline: 'Batas respons *', sponsor_request_message: 'Pesan undangan (opsional)', sponsor_request_message_placeholder: 'Ceritakan alasan kolaborasi ini cocok untuk calon mitra.', sponsor_request_save: 'Simpan draft', sponsor_request_before: 'Sebelum mengirim', sponsor_request_check_campaign: 'Campaign sudah terbit', sponsor_request_check_email: 'Email penerima benar', sponsor_request_check_proposal: 'Proposal dan penawaran awal lengkap', sponsor_request_check_deadline: 'Tetapkan batas respons', sponsor_request_recommend: 'Rekomendasi campaign', sponsor_request_recommend_title: 'Mungkin relevan untuk dipelajari', sponsor_request_recommend_help: 'Campaign terbit terbaru dari organisasi lain bisa jadi inspirasi untuk penawaran dan benefit.', sponsor_request_empty_recommend: 'Belum ada campaign rekomendasi.', sponsor_request_view_campaign: 'Lihat campaign →',
                stat_sponsor_invitations: 'Undangan perlu ditinjau', stat_sponsor_invitations_trend: 'Menunggu dan negosiasi', stat_partnerships_active: 'Kemitraan aktif', stat_partnerships_active_trend: 'Disepakati atau berlangsung', stat_partnerships_complete: 'Kemitraan selesai', stat_partnerships_complete_trend: 'Berstatus selesai', stat_reports: 'Dokumen laporan', stat_reports_trend: 'LPJ dan bukti promosi',
                data_summary_title: 'Ringkasan data workspace', data_summary_description: 'Jumlah data saat ini. Pilih baris untuk membuka modul terkait.'
            },
            en: {
                sidebar_badge: 'Collaboration Space',
                sidebar_tip: 'Manage your sponsorship proposals & partnerships transparently.',
                notif_title: 'Notifications',
                notif_count: '2 New',
                notif_mark_read: 'Mark as read',
                notif_status_approved: 'Approved',
                notif_status_submitted: 'Submitted',
                logged_in_as: 'Signed in as',
                edit_profile: 'Edit Profile',
                nav_home: 'Home Page',
                logout: 'Sign Out',
                edit_profile_title: 'Edit Your Profile',
                profile_label_name: 'Full Name / Organization Name',
                profile_label_email: 'Account Email',
                profile_change_password: 'Change Password (Optional)',
                profile_password_note: 'Leave blank if you do not want to change password.',
                profile_new_password: 'New Password',
                profile_confirm_password: 'Confirm New Password',
                cancel: 'Cancel',
                save_changes: 'Save Changes',
                activity_chart_title: 'Collaboration activity',
                activity_chart_subtitle: 'Changes recorded during the last 7 days',
                account_status: 'Account status',
                account_access_summary: 'Workspace access status',
                email_verification: 'Email verification',
                recent_activity: 'Recent activity',
                workspace_updates: 'Workspace updates',
                nav_admin: 'Admin', nav_ormawa: 'Student organization', nav_sponsor: 'Sponsor', nav_dashboard: 'Overview',
                nav_verification: 'Organization verification', nav_reports: 'LPJ/PoP documents', nav_audit: 'Audit trail',
                nav_event: 'Events', nav_campaign: 'Campaigns', nav_publication: 'Publication', nav_sponsorship: 'Sponsorship',
                nav_invitations: 'Invitations', nav_partnerships: 'Partnerships',
                status_active: 'Active', status_pending: 'Pending', status_suspended: 'Suspended', status_approved: 'Approved',
                status_rejected: 'Rejected', status_agreed: 'Agreed', status_ongoing: 'Ongoing', status_completed: 'Completed',
                status_negotiating: 'Negotiating', status_expired: 'Expired', status_draft: 'Draft',
                export_pdf: 'Export summary PDF', export_excel: 'Export summary Excel', activity_period: '7 days',
                account_active_text: 'Your account can use features allowed by its role and permissions.', account_restricted_text: 'Some features may be unavailable until the account status changes.',
                email_verified: 'Verified', email_not_verified: 'Not verified', activity_empty: 'No activity yet', activity_empty_description: 'Changes will appear here after the system records activity.',
                data_summary_title: 'Workspace data summary', data_summary_description: 'Current record counts. Select a row to open its module.',
                data_verifications: 'Organization verifications pending', data_suspended_accounts: 'Suspended accounts', data_published_campaigns: 'Published campaigns', data_active_partnerships: 'Active partnerships',
                data_events: 'Events', data_draft_campaigns: 'Draft campaigns', data_review_campaigns: 'Campaigns awaiting review', data_sponsorship_requests: 'Sponsorship proposals',
                data_invitations_pending: 'Invitations awaiting response', data_partnerships_complete: 'Completed partnerships', data_reports: 'Report documents',
                stat_users_active: 'Active users', stat_users_active_trend: 'Accounts with access enabled',
                stat_verification_pending: 'Pending verification', stat_verification_pending_trend: 'Needs admin review',
                stat_campaigns_published: 'Active campaigns', stat_campaigns_published_trend: 'Published campaigns',
                stat_partnerships_active: 'Active partnerships', stat_partnerships_active_trend: 'Agreed or in progress',
                stat_campaigns: 'Campaigns', stat_campaigns_trend: 'All campaign statuses',
                stat_invitations_pending: 'Incoming proposals', stat_invitations_pending_trend: 'Awaiting sponsor response',
                stat_support_value: 'Support value', stat_support_value_trend: 'Agreed partnership terms',
                stat_sponsor_invitations: 'Invitations to review', stat_sponsor_invitations_trend: 'Pending or negotiating',
                stat_partnerships_complete: 'Completed partnerships', stat_partnerships_complete_trend: 'Marked complete',
                stat_reports: 'Report documents', stat_reports_trend: 'LPJ and proof of promotion',
                admin_dashboard_heading: 'Platform overview', admin_dashboard_description: 'Monitor workspace health, user access, and collaboration activity in one place.',
                ormawa_dashboard_heading: 'Your collaboration space', ormawa_dashboard_description: 'Manage your organization’s path to impactful partnerships.',
                sponsor_workspace: 'Sponsor workspace', welcome: 'Welcome', sponsor_dashboard_description: 'Track invitations, partnerships, and reports from organizations you work with.',
                sponsor_account_description: 'Access and verification for this workspace.', sponsor_account_active: 'Account is ready to use', sponsor_account_inactive: 'Account is not active', sponsor_account_access: 'Available features follow your account status and Sponsor role.',
                latest_invitations: 'Recent invitations', latest_invitations_help: 'Waiting for review or under negotiation.', all_invitations: 'All invitations →', latest_partnerships: 'Recent partnerships', latest_partnerships_help: 'Agreements and ongoing collaboration.', all_partnerships: 'All partnerships →', sponsor_recent_activity_help: 'Changes recorded for your Sponsor account.',
                empty_invitations_title: 'No invitations yet', empty_invitations_description: 'Sponsorship invitations sent to this account email will appear here.', empty_partnerships_title: 'No partnerships yet', empty_partnerships_description: 'A partnership is recorded after both sides agree to the same terms.',
                form_event_label: 'Select event *', form_event_placeholder: '-- Select an event --', form_campaign_title: 'Campaign title *', form_campaign_summary: 'Campaign summary', form_campaign_description: 'Full description', form_proposal_upload: 'Upload sponsorship proposal (PDF, max 5 MB)', form_current_file: 'Current file:', form_preview: 'Preview', form_download: 'Download',
                form_sponsor_needs: 'Sponsor needs', form_sponsor_needs_help: 'Add requested support as money, goods, or services.', form_add_need: '+ Add need', form_money: 'Money', form_goods: 'Goods', form_service: 'Services', form_need_name: 'Need name *', form_amount: 'Amount (IDR)', form_quantity: 'Quantity', form_notes: 'Notes', form_remove_row: 'Remove',
                form_promo_benefits: 'Sponsor promotion benefits', form_promo_benefits_help: 'List the benefits offered to the sponsor.', form_add_benefit: '+ Add benefit', form_benefit_tier: 'Category / tier (optional)', form_benefit_title: 'Benefit title *', form_benefit_description: 'Benefit details',
                campaign_create_title: 'Create campaign', campaign_create_help: 'New campaigns are saved as drafts. Add a PDF proposal, sponsor needs, and benefits.', campaign_edit_title: 'Edit campaign', campaign_edit_help: 'Update campaign details:', form_cancel: 'Cancel', form_save_draft: 'Save draft', form_save_changes: 'Save changes',
                sponsor_request_new_title: 'New sponsorship request', sponsor_request_back: '← Sponsorship', sponsor_request_eyebrow: 'OUTREACH / NEW REQUEST', sponsor_request_heading: 'Find common ground.', sponsor_request_intro: 'Each invitation is linked to one event and one sponsor contact.', sponsor_request_errors: 'Please review the highlighted fields.', sponsor_request_campaign: 'Published campaign *', sponsor_request_pick_campaign: 'Select a campaign', sponsor_request_company: 'Company name *', sponsor_request_contact: 'Contact person', sponsor_request_email: 'Sponsor contact email *', sponsor_request_deadline: 'Response deadline *', sponsor_request_message: 'Invitation message (optional)', sponsor_request_message_placeholder: 'Explain why this collaboration could be a good fit.', sponsor_request_save: 'Save draft', sponsor_request_before: 'Before sending', sponsor_request_check_campaign: 'The campaign is published', sponsor_request_check_email: 'The recipient email is correct', sponsor_request_check_proposal: 'The proposal and initial offer are complete', sponsor_request_check_deadline: 'Set a response deadline', sponsor_request_recommend: 'Campaign recommendations', sponsor_request_recommend_title: 'Explore similar campaigns', sponsor_request_recommend_help: 'Recently published campaigns can inspire your offer and sponsor benefits.', sponsor_request_empty_recommend: 'No campaign recommendations yet.', sponsor_request_view_campaign: 'View campaign →',
                stat_sponsor_invitations: 'Invitations to review', stat_sponsor_invitations_trend: 'Pending or negotiating', stat_partnerships_active: 'Active partnerships', stat_partnerships_active_trend: 'Agreed or in progress', stat_partnerships_complete: 'Completed partnerships', stat_partnerships_complete_trend: 'Marked complete', stat_reports: 'Report documents', stat_reports_trend: 'LPJ and proof of promotion',
                data_summary_title: 'Workspace data summary', data_summary_description: 'Current record counts. Select a row to open its module.'
            }
        };

        function setAppLanguage(lang) {
            localStorage.setItem('collab_lang', lang);
            document.documentElement.lang = lang;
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

            const dict = translations[lang] || translations.id;
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (dict[key]) {
                    el.textContent = dict[key];
                }
            });
            document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                const key = el.getAttribute('data-i18n-placeholder');
                if (dict[key]) {
                    el.placeholder = dict[key];
                    const editor = el.id ? window.tinymce?.get(el.id) : null;
                    if (editor) {
                        editor.options.set('placeholder', dict[key]);
                        editor.getBody()?.setAttribute('data-mce-placeholder', dict[key]);
                    }
                }
            });
        }

        updateThemeIcons();
        setAppLanguage(localStorage.getItem('collab_lang') || 'id');

        document.addEventListener('click', function(e) {
            if (!e.target.closest('#notif-toggle') && !e.target.closest('#notif-dropdown')) {
                document.getElementById('notif-dropdown')?.classList.remove('active');
            }
            if (!e.target.closest('#profile-toggle') && !e.target.closest('#profile-dropdown')) {
                document.getElementById('profile-dropdown')?.classList.remove('active');
            }
        });
    </script>
</body>

</html>
