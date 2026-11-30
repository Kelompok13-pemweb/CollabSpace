<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CollabSpace menghubungkan organisasi mahasiswa dan sponsor untuk mengelola kolaborasi dengan lebih terarah.">
    <title>@yield('title', 'Kolaborasi yang berdampak') · CollabSpace</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon-192x192.png') }}?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <script>
        if (localStorage.getItem('collab_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="public-smooth-scroll min-h-screen bg-[#FAFBFF] text-[#0F172A] antialiased dark:bg-[#0B0F19] dark:text-[#F8FAFC]">
    <header class="border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-[#131A2A]/90">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 w-auto dark:hidden">
                <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="hidden h-8 w-auto dark:block">
            </a>
            @auth
                <a class="secondary-button" href="{{ route(auth()->user()->hasRole('super_admin') ? 'admin.dashboard' : (auth()->user()->hasRole('ormawa') ? 'ormawa.dashboard' : 'sponsor.dashboard')) }}">Ruang kerja</a>
            @else
                <a class="secondary-button" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </header>
    @yield('content')
    @stack('scripts')
</body>
</html>
