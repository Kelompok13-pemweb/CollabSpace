@extends('layouts.app')
@section('title', 'Request sponsorship baru')
@section('titleKey', 'sponsor_request_new_title')
@section('content')
<div class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
    <a href="{{ route('ormawa.sponsorship-requests.index') }}" class="text-sm font-semibold text-[#6C63FF]" data-i18n="sponsor_request_back">← Sponsorship</a>
    <div class="mt-4 grid gap-6 lg:grid-cols-[1.3fr_.7fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-[#131A2A]">
            <p class="text-sm font-semibold text-[#6C63FF]" data-i18n="sponsor_request_eyebrow">OUTREACH / REQUEST BARU</p>
            <h2 class="mt-2 text-2xl font-bold" data-i18n="sponsor_request_heading">Temukan titik temu.</h2>
            <p class="mt-2 text-sm text-slate-500" data-i18n="sponsor_request_intro">Undangan selalu terkait dengan satu event dan satu alamat sponsor.</p>
            @if($errors->any())<div class="mt-5 rounded-xl bg-rose-50 p-4 text-sm text-rose-700" data-i18n="sponsor_request_errors">Periksa kembali data yang ditandai.</div>@endif
            <form method="POST" action="{{ route('ormawa.sponsorship-requests.store') }}" class="mt-6 space-y-5">@csrf
                <div>
                    <label class="field-label" for="campaign_id" data-i18n="sponsor_request_campaign">Campaign terbit *</label>
                    <select required id="campaign_id" name="campaign_id" class="field-input"><option value="" data-i18n="sponsor_request_pick_campaign">Pilih campaign</option>@foreach($campaigns as $campaign)<option value="{{ $campaign->id }}" @selected(old('campaign_id')==$campaign->id)>{{ $campaign->title }} · {{ $campaign->event->title }}</option>@endforeach</select>
                    @error('campaign_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label class="field-label" for="sponsor_name" data-i18n="sponsor_request_company">Nama perusahaan *</label><input required class="field-input" id="sponsor_name" name="sponsor_name" value="{{ old('sponsor_name') }}" placeholder="Kopi Koma">@error('sponsor_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                    <div><label class="field-label" for="contact_name" data-i18n="sponsor_request_contact">Nama PIC</label><input class="field-input" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" placeholder="Dinda Maharani"></div>
                </div>
                <div><label class="field-label" for="sponsor_email" data-i18n="sponsor_request_email">Email PIC sponsor *</label><input type="email" required class="field-input" id="sponsor_email" name="sponsor_email" value="{{ old('sponsor_email') }}" placeholder="mitra@perusahaan.id">@error('sponsor_email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="field-label" for="response_due_at" data-i18n="sponsor_request_deadline">Batas respons *</label><input type="datetime-local" required class="field-input" id="response_due_at" name="response_due_at" value="{{ old('response_due_at') }}" min="{{ now()->format('Y-m-d\\TH:i') }}">@error('response_due_at')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror</div>
                <div><label class="field-label" for="invitation_message" data-i18n="sponsor_request_message">Pesan undangan (opsional)</label><textarea class="field-input" id="invitation_message" name="invitation_message" rows="4" data-i18n-placeholder="sponsor_request_message_placeholder" placeholder="Ceritakan alasan kolaborasi ini cocok untuk calon mitra.">{{ old('invitation_message') }}</textarea></div>
                <button class="primary-button" data-i18n="sponsor_request_save">Simpan draft</button>
            </form>
        </section>
        <aside class="space-y-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-[#131A2A]"><h3 class="font-bold" data-i18n="sponsor_request_before">Sebelum mengirim</h3><ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300"><li>✓ <span data-i18n="sponsor_request_check_campaign">Campaign sudah terbit</span></li><li>✓ <span data-i18n="sponsor_request_check_email">Email penerima benar</span></li><li>✓ <span data-i18n="sponsor_request_check_proposal">Proposal dan penawaran awal lengkap</span></li><li>✓ <span data-i18n="sponsor_request_check_deadline">Tetapkan batas respons</span></li></ul></div>
            <div class="rounded-2xl bg-gradient-to-br from-violet-50 to-sky-50 p-5 dark:from-slate-800 dark:to-slate-900"><p class="text-xs font-bold uppercase tracking-wide text-violet-600" data-i18n="sponsor_request_recommend">Rekomendasi campaign</p><h3 class="mt-1 font-bold" data-i18n="sponsor_request_recommend_title">Mungkin relevan untuk dipelajari</h3><p class="mt-1 text-xs text-slate-500" data-i18n="sponsor_request_recommend_help">Campaign terbit terbaru dari organisasi lain bisa jadi inspirasi untuk penawaran dan benefit.</p><div class="mt-4 space-y-3">@forelse($recommended as $item)<a class="block rounded-xl bg-white/80 p-3 text-sm dark:bg-slate-800" href="{{ route('campaigns.public.show', $item->slug) }}"><span class="font-semibold">{{ $item->title }}</span><span class="mt-1 block text-xs text-slate-500">{{ $item->event->title }} · {{ $item->event->location }}</span><span class="mt-2 block text-xs text-violet-600" data-i18n="sponsor_request_view_campaign">Lihat campaign →</span></a>@empty<p class="text-sm text-slate-500" data-i18n="sponsor_request_empty_recommend">Belum ada campaign rekomendasi.</p>@endforelse</div></div>
        </aside>
    </div>
</div>
@endsection
