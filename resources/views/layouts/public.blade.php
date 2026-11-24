<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="CollabSpace menghubungkan organisasi mahasiswa dan sponsor untuk mengelola kolaborasi dengan lebih terarah.">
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
    @yield('content')
    @stack('scripts')
</body>
</html>
