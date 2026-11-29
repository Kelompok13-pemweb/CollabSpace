@extends('layouts.guest')
@section('title', 'Lupa kata sandi')
@section('content')
    <div class="mb-1">
    <h2 class="flex items-center gap-2 text-2xl font-bold tracking-tight text-slate-800 dark:text-white"><x-ui-icon name="lock" class="h-6 w-6 text-[#6C63FF]" /><span data-i18n="forgot_title">Lupa kata sandi?</span></h2>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400" data-i18n="forgot_description">Masukkan email kamu, nanti kami kirim link reset.</p>
    </div>
    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">@csrf
        <div>
            <label for="email" class="field-label" data-i18n="profile_label_email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="field-input" placeholder="nama@organisasi.ac.id">
            <x-form-error field="email" />
        </div>
        <button class="primary-button w-full" data-i18n="send_reset">Kirim tautan pemulihan</button>
    </form>
    <p class="mt-5 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline">← Kembali ke masuk</a>
    </p>
@endsection
