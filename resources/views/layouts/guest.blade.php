<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akun') · CollabSpace</title>
    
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

<body class="guest-layout-bg antialiased">
    <main class="relative flex min-h-screen items-center justify-center px-4 py-8 sm:py-12">
        <div class="relative w-full max-w-[960px]">
            <div class="guest-card grid overflow-hidden lg:grid-cols-[0.88fr_1.12fr]">
                {{-- Left Side: Vibrant Gen-Z visual branding panel --}}
                <aside class="guest-side relative hidden min-h-[600px] flex-col justify-between p-8 text-white lg:flex">
                    <div class="guest-side-pattern"></div>
                    <div class="relative">
                        <a href="{{ route('home') }}" class="inline-block bg-white/95 rounded-xl px-3 py-1.5 shadow-sm hover:bg-white transition">
                            <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-7 w-auto object-contain">
                        </a>
                    </div>
                    <div class="relative my-auto">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                            <span>⚡</span>
                            <span>Platform Mahasiswa #1</span>
                        </div>
                        <h1 class="mt-4 text-3xl font-extrabold leading-tight">
                            Ruang kolaborasi buat ide-ide keren kampusmu. 🚀
                        </h1>
                        <p class="mt-3 text-sm leading-relaxed text-white/90">
                            Hubungkan kegiatan organisasi mahasiswa dan mitra sponsor dalam satu workspace yang rapi & transparan.
                        </p>
                        
                        <div class="mt-6 space-y-2.5">
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span>Alur pengajuan sponsorship serba jelas</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span>Verifikasi akun resmi anti-ribet</span>
                            </div>
                            <div class="flex items-center gap-2.5 text-xs font-medium text-white/90">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400 text-slate-900 font-bold text-[10px]">✓</span>
                                <span>Notifikasi real-time persetujuan mitra</span>
                            </div>
                        </div>
                    </div>
                    <div class="relative border-t border-white/15 pt-4 text-xs text-white/70 flex items-center justify-between">
                        <span>© {{ date('Y') }} CollabSpace</span>
                        <a href="{{ route('home') }}" class="hover:underline">← Ke Halaman Utama</a>
                    </div>
                </aside>

                {{-- Right Side: Form Area --}}
                <section class="flex min-h-[560px] items-center px-6 py-8 sm:px-10 lg:px-12 bg-white dark:bg-[#131A2A]">
                    <div class="mx-auto w-full max-w-sm">
                        <div class="mb-6 lg:hidden">
                            <a href="{{ route('home') }}" class="inline-block">
                                <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 w-auto object-contain">
                            </a>
                        </div>
                        @if (session('status'))
                            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-800">
                                <svg class="h-4 w-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                                <span>{{ session('status') }}</span>
                            </div>
                        @endif
                        @yield('content')
                    </div>
                </section>
            </div>
        </div>
    </main>
    @stack('scripts')
</body>

</html>
