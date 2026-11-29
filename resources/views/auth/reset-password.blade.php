@extends('layouts.guest')
@section('title', 'Atur ulang kata sandi')
@section('content')
    <div class="mb-1">
        <h2 class="flex items-center gap-2 text-2xl font-bold tracking-tight text-slate-800 dark:text-white"><x-ui-icon name="lock" class="h-6 w-6 text-[#6C63FF]" /><span data-i18n="reset_title">Kata sandi baru</span></h2>
        <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400" data-i18n="reset_description">Pilih kata sandi yang kuat dan unik.</p>
    </div>
    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label for="email" class="field-label" data-i18n="profile_label_email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required class="field-input">
            <x-form-error field="email" />
        </div>
        <div>
            <label for="password" class="field-label" data-i18n="new_password">Kata sandi baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required class="field-input">
            <x-form-error field="password" />
        </div>
        <div>
            <label for="password_confirmation" class="field-label" data-i18n="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="field-input">
        </div>
        <button class="primary-button w-full" data-i18n="save_password">Simpan kata sandi</button>
    </form>
@endsection
