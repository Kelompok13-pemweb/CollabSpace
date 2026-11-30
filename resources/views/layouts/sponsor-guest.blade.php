<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Sponsor') · CollabSpace</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F8FC] text-slate-900 antialiased dark:bg-[#0B0F19] dark:text-slate-100">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-[#131A2A]">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" aria-label="CollabSpace — halaman utama" class="shrink-0">
                    <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-10 w-auto object-contain dark:hidden">
                    <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="hidden h-10 w-auto object-contain dark:block">
                </a>
                <span class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700 dark:bg-violet-950/50 dark:text-violet-300">Portal sponsor privat</span>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('status'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-[#131A2A]">
            <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">
                <span>© {{ date('Y') }} CollabSpace</span>
                <span>Jangan bagikan tautan privat ini kepada orang lain.</span>
            </div>
        </footer>
    </div>
</body>
</html>
