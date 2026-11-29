@extends('layouts.guest')
@section('title', 'Verifikasi email')
@section('content')
    <div class="text-center sm:text-left">
        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-[#6C63FF]/10 to-[#339AF0]/10 text-[#6C63FF]"><x-ui-icon name="mail" class="h-7 w-7" /></div>
        <h2 class="text-2xl font-bold tracking-tight text-slate-800 dark:text-white" data-i18n="verify_title">Cek email kamu</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
            <span data-i18n="verify_prefix">Kami udah kirim tautan verifikasi ke</span>
            <strong class="text-slate-700 dark:text-slate-200">{{ auth()->user()->email }}</strong><span data-i18n="verify_suffix">. Klik tautan itu untuk lanjut ya!</span>
        </p>
    </div>
    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">@csrf
        <button class="primary-button w-full" data-i18n="resend_verification">Kirim ulang email</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf
        <button class="w-full rounded-xl border border-slate-200 dark:border-slate-700 px-4 py-2.5 text-sm font-medium text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
            <span data-i18n="logout">Keluar dari akun</span>
        </button>
    </form>
@endsection
