@extends('layouts.sponsor-guest')
@section('title', 'Akses tidak tersedia')
@section('content')
<section class="mx-auto max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-[#131A2A]">
    <p class="text-sm font-semibold uppercase tracking-wide text-[#6C63FF]">Akses tidak tersedia</p>
    <h1 class="mt-2 text-2xl font-bold sm:text-3xl">Undangan ini belum bisa dibuka</h1>
    <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $reason }}</p>
    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">Jika masa akses habis atau tautan dicabut, minta Ormawa mengirim ulang undangan.</p>
    <a href="{{ route('home') }}" class="secondary-button mt-6">Kembali ke halaman utama</a>
</section>
@endsection
