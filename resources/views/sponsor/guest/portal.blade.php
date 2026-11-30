@extends('layouts.sponsor-guest')
@section('title', 'Portal Sponsor')
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-[#6C63FF]">Portal Sponsor Guest</p>
        <p class="mt-1 text-xs text-slate-500">Penawaran {{ $sponsorshipRequest->code }} · Akses privat</p>
    </div>
</div>
<h1 class="text-3xl font-bold">Penawaran untuk {{ $sponsorshipRequest->sponsor_name }}</h1>
<p class="mt-2 text-sm text-slate-500">Tautan privat untuk {{ $sponsorshipRequest->code }}. Email sponsor: {{ $sponsorshipRequest->sponsor_email }}.</p>

<div class="mt-6 grid gap-5">
    <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <span class="text-xs font-semibold uppercase text-violet-600">{{ $sponsorshipRequest->user->name }} · Ormawa</span>
                <h2 class="mt-1 text-xl font-bold">{{ $sponsorshipRequest->campaign->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $sponsorshipRequest->event->title }} · {{ $sponsorshipRequest->event->event_date->format('d M Y') }} · {{ $sponsorshipRequest->event->location }}</p>
            </div>
            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ ucfirst($sponsorshipRequest->status) }}</span>
        </div>
        <x-rich-text :content="$sponsorshipRequest->campaign->summary" class="mt-4 text-sm" />
        <x-rich-text :content="$sponsorshipRequest->campaign->description" class="mt-3 text-sm text-slate-600 dark:text-slate-300" />
        @if($sponsorshipRequest->campaign->proposal_path)
            <div class="mt-4 flex flex-wrap gap-3">
                <a class="secondary-button" target="_blank" rel="noopener" href="{{ route('sponsor.guest.proposal', $token) }}">Pratinjau proposal PDF</a>
                <a class="text-sm font-semibold text-violet-600" href="{{ route('sponsor.guest.proposal', $token) }}?download=1">Unduh proposal</a>
            </div>
        @endif
    </section>

    <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
        <h2 class="text-lg font-bold">Kebutuhan sponsor</h2>
        <div class="mt-3 space-y-3">
            @forelse($sponsorshipRequest->campaign->sponsorshipItems as $item)
                <article class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                    <div class="flex flex-wrap justify-between gap-2"><h3 class="font-semibold">{{ $item->item_name }}</h3><span class="text-xs font-semibold uppercase text-violet-600">{{ $item->type }}</span></div>
                    <p class="mt-1 text-sm text-slate-500">Jumlah: {{ $item->quantity }}@if($item->target_amount) · Target Rp{{ number_format((float) $item->target_amount, 0, ',', '.') }}@endif</p>
                    @if($item->notes)<x-rich-text :content="$item->notes" class="mt-2 text-sm" />@endif
                </article>
            @empty
                <p class="text-sm text-slate-500">Tidak ada rincian kebutuhan tambahan.</p>
            @endforelse
        </div>
        <h2 class="mt-6 text-lg font-bold">Benefit untuk sponsor</h2>
        <div class="mt-3 space-y-3">
            @forelse($sponsorshipRequest->campaign->benefits as $benefit)
                <article class="rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                    <h3 class="font-semibold">{{ $benefit->title }}</h3>
                    @if($benefit->tier_or_category)<p class="mt-1 text-xs text-violet-600">{{ $benefit->tier_or_category }}</p>@endif
                    <x-rich-text :content="$benefit->description" class="mt-2 text-sm text-slate-500" />
                </article>
            @empty
                <p class="text-sm text-slate-500">Belum ada benefit yang dicantumkan.</p>
            @endforelse
        </div>
    </section>

    @if($currentOffer)
        <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
            <p class="text-xs font-semibold uppercase text-slate-500">Penawaran terkini · v{{ $currentOffer->version }}</p>
            <h2 class="mt-1 text-2xl font-bold text-violet-600">{{ $currentOffer->amount ? 'Rp '.number_format((float) $currentOffer->amount, 0, ',', '.') : 'Dukungan sponsorship' }}</h2>
            <x-rich-text :content="$currentOffer->note" class="mt-2 text-sm text-slate-600 dark:text-slate-300" />
            <p class="mt-4 text-xs text-slate-500">Kedua pihak harus menyetujui versi yang sama. Counter-offer membuat versi baru tanpa menghapus riwayat sebelumnya.</p>

            @if(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true))
                @if(!$currentOffer->approvals->contains('approver_type', 'sponsor'))
                    <form method="POST" action="{{ route('sponsor.guest.approve', $token) }}" class="mt-5 rounded-xl bg-violet-50 p-4 dark:bg-slate-800">
                        @csrf
                        <label class="field-label" for="approver_name">Nama pemberi persetujuan</label>
                        <input class="field-input" required maxlength="120" name="approver_name" id="approver_name" value="{{ $sponsorshipRequest->contact_name }}">
                        <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="approved" value="1" required> Saya menyetujui terms versi {{ $currentOffer->version }}.</label>
                        <button class="primary-button mt-4 w-full">Setujui versi {{ $currentOffer->version }}</button>
                    </form>
                @else
                    <p class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">Versi ini sudah disetujui sponsor.</p>
                @endif
                <details class="mt-4 rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                    <summary class="cursor-pointer text-sm font-semibold">Ajukan counter-offer</summary>
                    <form method="POST" action="{{ route('sponsor.guest.offers', $token) }}" class="mt-4 space-y-3">
                        @csrf
                        <label class="field-label">Nominal dukungan (Rp)</label><input type="number" min="0" step="1000" class="field-input" name="amount" value="{{ $currentOffer->amount }}">
                        <label class="field-label">Usulan / catatan</label><textarea class="field-input" name="note" required maxlength="2000" rows="3"></textarea>
                        <button class="secondary-button">Kirim counter-offer</button>
                    </form>
                </details>
            @endif
        </section>
    @endif

    @if(in_array($sponsorshipRequest->status, ['ongoing', 'completed'], true))
        <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
            <h2 class="text-lg font-bold">Laporan LPJ / PoP</h2>
            <p class="mt-1 text-sm text-slate-500">Dokumen yang dibagikan Ormawa untuk kemitraan ini.</p>
            <div class="mt-4 space-y-3">
                @forelse($sponsorshipRequest->reports->whereIn('type', ['lpj', 'pop']) as $report)
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 p-4 dark:bg-slate-800">
                        <div><p class="font-semibold">{{ $report->title }}</p><p class="mt-1 text-xs text-slate-500">{{ strtoupper($report->type) }} · {{ $report->category }} · {{ $report->created_at->format('d M Y') }}</p></div>
                        <div class="flex gap-3"><a class="text-sm font-semibold text-violet-600" target="_blank" rel="noopener" href="{{ route('sponsor.guest.reports.preview', [$token, $report]) }}">Pratinjau</a><a class="text-sm font-semibold text-violet-600" href="{{ route('sponsor.guest.reports.download', [$token, $report]) }}">Unduh</a></div>
                    </article>
                @empty
                    <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500 dark:bg-slate-800">Belum ada laporan LPJ atau PoP yang diunggah.</p>
                @endforelse
            </div>
        </section>
    @endif

    @if(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true))
        <details class="rounded-xl border border-rose-200 p-4"><summary class="cursor-pointer text-sm font-semibold text-rose-700">Tolak penawaran</summary><form method="POST" action="{{ route('sponsor.guest.reject', $token) }}" class="mt-3 space-y-3">@csrf<textarea class="field-input" name="reason" maxlength="1000" rows="2" placeholder="Alasan (opsional)"></textarea><button class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Konfirmasi penolakan</button></form></details>
    @endif

    <section class="rounded-2xl border border-slate-200 p-5 dark:border-slate-700">
        <h2 class="font-bold">Diskusi</h2>
        <div class="mt-3 max-h-56 space-y-3 overflow-y-auto">
            @forelse($sponsorshipRequest->messages as $message)
                <div class="rounded-xl bg-slate-50 p-3 text-sm dark:bg-slate-800"><p class="text-xs font-semibold text-violet-600">{{ ucfirst($message->sender_type) }} · {{ $message->created_at->format('d M Y H:i') }}</p><x-rich-text :content="$message->body" class="mt-1" /></div>
            @empty
                <p class="text-sm text-slate-500">Belum ada percakapan.</p>
            @endforelse
        </div>
        @if(in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true))
            <form method="POST" action="{{ route('sponsor.guest.messages', $token) }}" class="mt-4 space-y-3">@csrf<textarea class="field-input" name="body" required maxlength="3000" rows="2" placeholder="Tulis tanggapan..."></textarea><button class="secondary-button">Kirim pesan</button></form>
        @endif
    </section>

    <aside class="rounded-xl bg-violet-50 p-4 text-sm text-slate-700 dark:bg-slate-800 dark:text-slate-200">
        Ingin menyimpan semua riwayat kemitraan dalam satu dashboard? <a class="font-semibold text-violet-700" href="{{ route('register', ['account_type' => 'sponsor', 'email' => $sponsorshipRequest->sponsor_email]) }}">Daftar akun Sponsor dengan email {{ $sponsorshipRequest->sponsor_email }}</a>. Pendaftaran bersifat opsional; portal ini tetap dapat digunakan tanpa akun.
    </aside>
</div>

<p class="mt-5 text-center text-xs text-slate-500">Informasi dan dokumen pada ruang ini bersifat privat. Jangan teruskan tautan ini.</p>
@endsection
