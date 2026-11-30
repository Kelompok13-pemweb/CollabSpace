@extends('layouts.app')

@section('title', 'Profil Organisasi')

@section('content')
    <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="surface-card">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">
            Profil Organisasi Mahasiswa
        </h1>

        <p class="text-slate-500 mb-6">
            Lengkapi informasi organisasi mahasiswa kamu.
        </p>

        {{-- Ringkasan status tinjauan dan catatan dari admin. --}}
        @php($verification = $profile?->verification)
        @php($verificationStatus = $verification?->status ?? 'incomplete')
        <div class="mb-6 rounded-xl border p-4 {{ $verificationStatus === 'approved' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($verificationStatus === 'revision_requested' || $verificationStatus === 'rejected' ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-amber-200 bg-amber-50 text-amber-800') }}">
            <p class="font-semibold">
                @if ($verificationStatus === 'approved') Disetujui
                @elseif ($verificationStatus === 'revision_requested') Perlu Revisi
                @elseif ($verificationStatus === 'rejected') Ditolak
                @elseif ($verificationStatus === 'pending') Menunggu Verifikasi Admin
                @else Profil Belum Lengkap
                @endif
            </p>
            <p class="mt-1 text-sm">{{ $verification?->verification_notes ?: 'Simpan profil untuk mengirim atau memperbarui data dalam antrean verifikasi admin.' }}</p>
        </div>

        @if (session('success'))
            <div role="status" class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-3 text-rose-700">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('ormawa.profile.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="field-label">Nama Legal Organisasi</label>
                <input type="text" name="legal_name"
                    value="{{ old('legal_name', $profile->legal_name ?? '') }}"
                    class="field-input" required>
                @error('legal_name')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="field-label">Jenis Organisasi</label>
                <input type="text" name="organization_type"
                    value="{{ old('organization_type', $profile->organization_type ?? '') }}"
                    class="field-input" required>
                @error('organization_type')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="field-label">Unit Kampus</label>
                <input type="text" name="campus_unit"
                    value="{{ old('campus_unit', $profile->campus_unit ?? '') }}"
                    class="field-input" required>
                @error('campus_unit')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="field-label">Kontak</label>
                <input type="text" name="contact"
                    value="{{ old('contact', $profile->contact ?? '') }}"
                    class="field-input" required>
                @error('contact')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="field-label">Data Pendukung</label>
                <textarea name="supporting_data" rows="4"
                    class="field-input min-h-28">{{ old('supporting_data', $profile->supporting_data ?? '') }}</textarea>
                @error('supporting_data')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="primary-button">
                Simpan Profil
            </button>
        </form>
    </div>
    </main>
@endsection
