@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
<div class="mb-2">
    <h2 class="flex items-center gap-2 text-2xl font-black tracking-tight text-slate-800 dark:text-white"><span data-i18n="login_title">Selamat Datang</span> <x-ui-icon name="users" class="h-6 w-6 text-[#6C63FF]" /></h2>
    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-relaxed" data-i18n="login_description">
        Masuk ke akun CollabSpace kamu untuk mengelola proposal & kemitraan kegiatan kampus.
    </p>
</div>

<form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
    @csrf
    <div>
        <label for="email" class="field-label" data-i18n="email_registered">Email Terdaftar</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="field-input" placeholder="nama@organisasi.ac.id">
        <x-form-error field="email" />
    </div>

    <div>
        <div class="flex items-center justify-between">
            <label for="password" class="field-label" data-i18n="password">Kata Sandi</label>
            <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline" data-i18n="forgot_password">
                Lupa sandi?
            </a>
        </div>
        <input id="password" name="password" type="password" autocomplete="current-password" required class="field-input" placeholder="••••••••••">
        <x-form-error field="password" />
    </div>

    <div class="flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 dark:border-slate-700 text-[#6C63FF] focus:ring-[#6C63FF]">
            <span data-i18n="remember_me">Ingat saya di perangkat ini</span>
        </label>
    </div>

    <button type="submit" class="primary-button w-full py-3 text-xs font-bold shadow-md hover:shadow-lg">
        <span data-i18n="login_submit">Masuk ke Workspace</span>
        <span aria-hidden="true">→</span>
    </button>
</form>

{{-- S&K Notice & Modal Trigger on Login --}}
<div class="mt-5 rounded-xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-3 text-center">
    <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
        <span data-i18n="terms_prefix">Dengan masuk, kamu menyetujui</span>
        <button type="button" onclick="document.getElementById('sk-login-modal').showModal()" class="font-bold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline" data-i18n="terms_link">
            Syarat & Ketentuan (S&K)
        </button>
        <span data-i18n="privacy_suffix">serta Kebijakan Privasi CollabSpace.</span>
    </p>
</div>

<p class="mt-5 text-center text-xs text-slate-500 dark:text-slate-400">
    <span data-i18n="no_account">Belum punya akun?</span>
    <a href="{{ route('register') }}" class="font-bold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline" data-i18n="register_link">
        Daftar Ormawa Baru
    </a>
</p>

@if (app()->environment('local'))
    <div class="mt-6 rounded-xl border border-blue-100 dark:border-blue-900 bg-blue-50/60 dark:bg-blue-950/40 p-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 dark:text-slate-200"><x-ui-icon name="bolt" class="h-4 w-4 text-amber-500" /> <span data-i18n="demo_access">Akses Demo Cepat</span></span>
            <span class="text-[10px] text-slate-500 dark:text-slate-400">pass: <code class="bg-white dark:bg-[#131A2A] text-slate-700 dark:text-slate-200 px-1.5 py-0.5 rounded text-[10px] font-mono">password</code></span>
        </div>
        <div class="mt-2.5 grid grid-cols-3 gap-1.5">
            @foreach ([['Admin', 'admin@collabspace.test'], ['Ormawa', 'ormawa@collabspace.test'], ['Sponsor', 'sponsor@collabspace.test']] as [$label, $email])
                <button type="button" data-demo-email="{{ $email }}" class="rounded-lg border border-blue-100 dark:border-blue-800 bg-white dark:bg-[#131A2A] py-1.5 px-2 text-[11px] font-bold text-[#6C63FF] dark:text-[#A5A0FF] shadow-2xs hover:bg-[#6C63FF] hover:text-white transition">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
@endif

{{-- S&K Modal --}}
<dialog id="sk-login-modal" class="app-dialog w-[calc(100%-2rem)] max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <x-ui-icon name="document" class="h-5 w-5 text-[#6C63FF]" />
            <h2 class="font-bold text-slate-800 dark:text-white text-sm" data-i18n="terms_title">Syarat & Ketentuan Layanan</h2>
        </div>
        <button type="button" onclick="document.getElementById('sk-login-modal').close()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="px-6 py-5 max-h-[60vh] overflow-y-auto text-xs text-slate-600 dark:text-slate-300 leading-relaxed space-y-3">
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="terms_security">1. Keamanan & Akun</h3>
        <p data-i18n="terms_security_body">Setiap pengguna wajib menjaga kerahasiaan kata sandi akun dan bertanggung jawab atas setiap aktivitas yang dilakukan melalui akun tersebut.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="terms_usage">2. Penggunaan Platform</h3>
        <p data-i18n="terms_usage_body">Layanan CollabSpace diperuntukkan khusus pengelolaan kerja sama sponsorship organisasi mahasiswa yang terdaftar dan mitra legal.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="terms_integrity">3. Verifikasi & Integritas Data</h3>
        <p data-i18n="terms_integrity_body">Informasi proposal dan laporan pendanaan yang diunggah harus akurat, valid, dan dapat dipertanggungjawabkan kepada pihak kampus serta sponsor.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]" data-i18n="terms_privacy">4. Kerahasiaan Kontak</h3>
        <p data-i18n="terms_privacy_body">Data kontak mitra sponsorship tidak diperkenankan disalahgunakan di luar konteks kerja sama kegiatan yang diajukan.</p>
    </div>
    <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4">
        <button type="button" onclick="document.getElementById('sk-login-modal').close()" class="primary-button w-full text-xs py-2.5">
            <span data-i18n="understood">Saya Mengerti</span>
        </button>
    </div>
</dialog>
@endsection
