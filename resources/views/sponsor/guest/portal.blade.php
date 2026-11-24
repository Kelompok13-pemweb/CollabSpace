@extends('layouts.guest')
@section('title', 'Portal Sponsor')
@section('content')
    <div class="mb-6">
        <img src="{{ asset('img/logo-full.png') }}" alt="CollabSpace" class="h-8 w-auto object-contain dark:hidden">
        <img src="{{ asset('img/logo-full-white.png') }}" alt="CollabSpace" class="h-8 w-auto object-contain hidden dark:block">
    </div>
    <p class="text-sm font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">Portal sponsor</p>
    <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">Ruang undangan Anda</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">Kerangka portal tamu siap dipakai. Verifikasi hash token, masa berlaku,
        dan pencabutan akan disambungkan bersama modul sponsorship.</p>
@endsection
