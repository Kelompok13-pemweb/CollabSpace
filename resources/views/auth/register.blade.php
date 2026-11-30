@extends('layouts.guest')
@php($accountType = old('account_type', request('account_type') === 'sponsor' ? 'sponsor' : 'ormawa'))
@section('title', $accountType === 'sponsor' ? 'Daftar Sponsor' : 'Daftar Ormawa')
@section('content')
<div class="mb-2">
    <h2 class="flex items-center gap-2 text-2xl font-black tracking-tight text-slate-800 dark:text-white"><span>{{ $accountType === 'sponsor' ? 'Daftarkan Sponsor' : 'Daftarkan Ormawa' }}</span><x-ui-icon name="sparkles" class="h-6 w-6 text-[#6C63FF]" /></h2>
    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
        Buat akun organisasi kamu. Setelah mendaftar, kami akan mengirimkan tautan verifikasi ke emailmu.
    </p>
</div>

<form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
    @csrf
    <div>
        <label for="account_type" class="field-label">Jenis akun</label>
        <select id="account_type" name="account_type" class="field-input" onchange="const target = new URL(window.location.href); target.searchParams.set('account_type', this.value); window.history.replaceState({}, '', target)">
            <option value="ormawa" @selected($accountType === 'ormawa')>Ormawa</option>
            <option value="sponsor" @selected($accountType === 'sponsor')>Sponsor</option>
        </select>
        <p class="mt-1 text-[11px] text-slate-500">Sponsor dapat mengakses undangan dan riwayat yang ditujukan ke email akun ini.</p>
    </div>
    <div>
        <label for="name" class="field-label">Nama Penanggung Jawab / Nama Ormawa</label>
        <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required class="field-input" placeholder="Contoh: BEM Fakultas Teknik">
        <x-form-error field="name" />
    </div>

    <div>
        <label for="email" class="field-label">Email Organisasi</label>
        <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" autocomplete="email" required class="field-input" placeholder="bem@kampus.ac.id">
        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Gunakan email aktif untuk verifikasi akun.</p>
        <x-form-error field="email" />
    </div>

    <div>
        <label for="password" class="field-label">Kata Sandi</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required class="field-input" placeholder="••••••••••">
        <p class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Minimal 10 karakter, harus kombinasi huruf dan angka.</p>
        <x-form-error field="password" />
    </div>

    <div>
        <label for="password_confirmation" class="field-label">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="field-input" placeholder="Ulangi kata sandi">
    </div>

    {{-- S&K Checkbox on Registration --}}
    <div class="rounded-xl border border-slate-100 dark:border-slate-800 bg-[#FAFBFF] dark:bg-[#1E293B] p-3">
        <label class="flex items-start gap-2.5 cursor-pointer">
            <input type="checkbox" name="agree_terms" value="1" required class="mt-0.5 rounded border-slate-300 dark:border-slate-700 text-[#6C63FF] focus:ring-[#6C63FF]">
            <span class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <span>Saya menyetujui</span>
                <button type="button" onclick="document.getElementById('sk-reg-modal').showModal()" class="font-bold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline">
                    Syarat & Ketentuan (S&K)
                </button>
                <span>serta Kebijakan Privasi CollabSpace.</span>
            </span>
        </label>
    </div>

    <button type="submit" class="primary-button w-full py-3 text-xs font-bold shadow-md hover:shadow-lg">
        <span>Buat Akun & Verifikasi Email</span>
        <span aria-hidden="true">→</span>
    </button>
</form>

<p class="mt-5 text-center text-xs text-slate-500 dark:text-slate-400">
    <span>Sudah punya akun?</span>
    <a href="{{ route('login') }}" class="font-bold text-[#6C63FF] dark:text-[#A5A0FF] hover:underline">
        Masuk di sini
    </a>
</p>

{{-- S&K Modal on Register --}}
<dialog id="sk-reg-modal" class="app-dialog w-[calc(100%-2rem)] max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <div class="border-b border-slate-100 dark:border-slate-800 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <x-ui-icon name="document" class="h-5 w-5 text-[#6C63FF]" />
            <h2 class="font-bold text-slate-800 dark:text-white text-sm">Syarat & Ketentuan Pendaftaran Ormawa</h2>
        </div>
        <button type="button" onclick="document.getElementById('sk-reg-modal').close()" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="px-6 py-5 max-h-[60vh] overflow-y-auto text-xs text-slate-600 dark:text-slate-300 leading-relaxed space-y-3">
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]">1. Keabsahan Akun Ormawa</h3>
        <p>Pendaftar menyatakan bahwa akun ini mewakili organisasi kemahasiswaan yang aktif dan memiliki mandat resmi untuk mengajukan kerja sama sponsorship.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]">2. Verifikasi Email Wajib</h3>
        <p>Akun baru wajib mengonfirmasi tautan verifikasi yang dikirimkan ke alamat email sebelum dapat mengakses fitur dashboard dan mengajukan proposal.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]">3. Transparansi Pendanaan</h3>
        <p>Ormawa bersedia memberikan laporan kegiatan dan pertanggungjawaban dana yang transparan kepada pihak sponsor yang telah menyetujui kemitraan.</p>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs uppercase tracking-wider text-[#6C63FF] dark:text-[#A5A0FF]">4. Pembatalan Kemitraan</h3>
        <p>Jika terjadi perubahan jadwal atau pembatalan acara, ormawa berkewajiban segera memberitahukan mitra sponsor melalui platform ini.</p>
    </div>
    <div class="border-t border-slate-100 dark:border-slate-800 px-6 py-4">
        <button type="button" onclick="document.getElementById('sk-reg-modal').close()" class="primary-button w-full text-xs py-2.5">
            <span>Saya Mengerti & Setuju</span>
        </button>
    </div>
</dialog>
@endsection
