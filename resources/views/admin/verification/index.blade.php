@extends('layouts.app')

@section('title', 'Verifikasi Organisasi')

@section('content')
    <main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Header halaman dan ringkasan fungsi verifikasi. --}}
        <header>
            <x-page-breadcrumb :items="[['label' => 'Admin', 'url' => route('admin.dashboard')], ['label' => 'Verifikasi Organisasi']]" />
            <p class="text-sm font-semibold text-violet-600">ADMINISTRASI</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Verifikasi Organisasi</h1>
            <p class="mt-2 text-sm text-slate-500">Tinjau profil Ormawa dan berikan keputusan tanpa meninggalkan halaman ini.</p>
        </header>

        {{-- Notifikasi hasil aksi dan kesalahan validasi. --}}
        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>
        @endif

        {{-- Form pencarian dan filter status antrean. --}}
        <x-table-toolbar>
            <form method="GET" class="grid gap-3 sm:grid-cols-[1fr_16rem_auto]">
                <label class="sr-only" for="search">Cari organisasi</label>
                <input id="search" name="search" value="{{ request('search') }}" class="field-input" placeholder="Cari nama, email, organisasi, atau unit kampus">
                <label class="sr-only" for="status">Filter status</label>
                <select id="status" name="status" class="field-input">
                    <option value="">Semua status</option>
                    <option value="incomplete" @selected(request('status') === 'incomplete')>Profil belum lengkap</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu tinjauan</option>
                    <option value="revision_requested" @selected(request('status') === 'revision_requested')>Perlu revisi</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                </select>
                <button class="primary-button" type="submit">Terapkan</button>
            </form>
        </x-table-toolbar>

        {{-- Daftar akun Ormawa, termasuk akun yang belum mengisi profil. --}}
        <x-component-card>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500 dark:border-slate-700">
                        <tr>
                            <th class="px-4 py-3">Organisasi / akun</th>
                            <th class="px-4 py-3">Unit kampus</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Catatan admin</th>
                            <th class="px-4 py-3 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($organizations as $organization)
                            @php
                                $profile = $organization->organizationProfile;
                                $verification = $profile?->verification;
                                $status = $verification?->status ?? 'incomplete';
                                $statusLabel = [
                                    'incomplete' => 'Profil belum lengkap',
                                    'pending' => 'Menunggu tinjauan',
                                    'revision_requested' => 'Perlu revisi',
                                    'approved' => 'Disetujui',
                                    'rejected' => 'Ditolak',
                                ][$status] ?? $status;
                            @endphp
                            <tr>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $profile?->legal_name ?: $organization->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $organization->email }} · {{ $profile?->organization_type ?: 'Jenis belum diisi' }}</p>
                                </td>
                                <td class="px-4 py-4 text-slate-600 dark:text-slate-300">{{ $profile?->campus_unit ?: 'Belum diisi' }}</td>
                                <td class="px-4 py-4"><x-status-badge :status="$status" /><span class="sr-only">{{ $statusLabel }}</span></td>
                                <td class="max-w-xs px-4 py-4 text-slate-600 dark:text-slate-300">{{ $verification?->verification_notes ?: '—' }}</td>
                                <td class="px-4 py-4 text-center">
                                    <button type="button" class="secondary-button mx-auto" aria-label="Tinjau {{ $profile?->legal_name ?: $organization->name }}" title="Tinjau detail" onclick="document.getElementById('review-{{ $organization->id }}').showModal()"><x-ui-icon name="preview" class="h-4 w-4" /><span>Tinjau detail</span></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-12 text-center text-slate-500">Tidak ada akun yang sesuai dengan pencarian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-5">{{ $organizations->links() }}</div>
        </x-component-card>

        {{-- Detail profil dan form keputusan untuk setiap Ormawa. --}}
        @foreach ($organizations as $organization)
            @php($profile = $organization->organizationProfile)
            @php($verification = $profile?->verification)
            <dialog id="review-{{ $organization->id }}" class="app-dialog w-[min(72rem,calc(100%-2rem))] rounded-2xl p-0 shadow-2xl backdrop:bg-slate-950/50">
                <div class="flex items-start justify-between border-b border-slate-200 p-5 dark:border-slate-700">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $profile?->legal_name ?: $organization->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $organization->email }}</p>
                    </div>
                    <button type="button" class="secondary-button" onclick="document.getElementById('review-{{ $organization->id }}').close()"><x-ui-icon name="close" class="h-4 w-4" /><span>Tutup</span></button>
                </div>
                <div class="max-h-[82vh] space-y-5 overflow-y-auto p-5">
                    {{-- Tampilkan profil lengkap dan tandai data yang belum tersedia. --}}
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div><dt class="text-xs text-slate-500">Nama legal organisasi</dt><dd class="mt-1 font-medium">{{ $profile?->legal_name ?: 'Belum diisi' }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Jenis organisasi</dt><dd class="mt-1 font-medium">{{ $profile?->organization_type ?: 'Belum diisi' }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Unit kampus</dt><dd class="mt-1 font-medium">{{ $profile?->campus_unit ?: 'Belum diisi' }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Kontak</dt><dd class="mt-1 font-medium">{{ $profile?->contact ?: 'Belum diisi' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Data pendukung</dt><dd class="mt-1 font-medium"><x-rich-text :content="$profile?->supporting_data ?: 'Belum diisi'" /></dd></div>
                        <div><dt class="text-xs text-slate-500">Kelengkapan profil</dt><dd class="mt-1 font-medium">{{ $profile && $profile->legal_name && $profile->organization_type && $profile->campus_unit && $profile->contact ? 'Data utama lengkap' : 'Data utama belum lengkap' }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Email akun</dt><dd class="mt-1 font-medium">{{ $organization->email }}</dd></div>
                    </dl>

                    {{-- Pratinjau dokumen privat tetap berada di modal yang sama. --}}
                    @if ($verification?->document_path)
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-3 dark:border-slate-700"><div class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300"><x-ui-icon name="document" class="h-5 w-5" /></span><div><p class="text-sm font-semibold">Dokumen pendukung</p><p class="mt-0.5 text-xs text-slate-500">Pratinjau satu halaman penuh</p></div></div><a href="{{ route('admin.verifications.document.download', $organization->id) }}" class="primary-button"><x-ui-icon name="download" class="h-4 w-4" /><span>Unduh dokumen</span></a></div>
                            <div class="bg-slate-100 p-2 dark:bg-slate-950"><iframe title="Pratinjau dokumen verifikasi" src="{{ route('admin.verifications.document', $organization->id) }}#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="h-[64vh] min-h-[420px] w-full rounded-xl bg-white shadow-inner"></iframe></div>
                        </div>
                    @else
                        <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Belum ada dokumen pendukung yang diunggah.</p>
                    @endif

                    {{-- Aksi persetujuan, revisi, dan penolakan dengan catatan wajib. --}}
                    <div class="space-y-4 border-t border-slate-200 pt-5">
                        <form method="POST" action="{{ route('admin.verifications.approve', $organization->id) }}">
                            @csrf
                            <button class="primary-button" type="submit"><x-ui-icon name="check" class="h-4 w-4" /><span>Setujui & aktifkan</span></button>
                        </form>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <form method="POST" action="{{ route('admin.verifications.revision', $organization->id) }}" class="space-y-2">
                                @csrf
                                <input type="hidden" name="review_organization_id" value="{{ $organization->id }}">
                                <textarea name="verification_notes" class="field-input plain-textarea min-h-28" placeholder="Catatan revisi wajib"></textarea>
                                <button class="secondary-button" type="submit"><x-ui-icon name="revision" class="h-4 w-4" /><span>Minta revisi</span></button>
                            </form>
                            <form method="POST" action="{{ route('admin.verifications.reject', $organization->id) }}" class="space-y-2">
                                @csrf
                                <input type="hidden" name="review_organization_id" value="{{ $organization->id }}">
                                <textarea name="verification_notes" class="field-input plain-textarea min-h-28" placeholder="Alasan penolakan wajib"></textarea>
                                <button class="secondary-button border-rose-200 text-rose-700" type="submit"><x-ui-icon name="close" class="h-4 w-4" /><span>Tolak pengajuan</span></button>
                            </form>
                        </div>
                    </div>
                </div>
            </dialog>
        @endforeach
    </main>
@endsection

@push('scripts')
    @if ($errors->any() && old('review_organization_id'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('review-{{ (int) old('review_organization_id') }}')?.showModal();
            });
        </script>
    @endif
@endpush
