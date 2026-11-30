@extends('layouts.app')

@section('title', 'Detail sponsorship')

@section('content')
<main class="mx-auto max-w-5xl space-y-5 p-4 sm:p-6 lg:p-8">
    <a href="{{ route('ormawa.sponsorship-requests.index') }}" class="text-sm font-semibold text-[#6C63FF]">← Sponsorship</a>

    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="space-y-5">
            <section class="surface-card">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-[#6C63FF]">{{ $sponsorshipRequest->code }} · {{ strtoupper($sponsorshipRequest->status) }}</p>
                        <h2 class="mt-2 text-2xl font-bold">{{ $sponsorshipRequest->sponsor_name }} · {{ $sponsorshipRequest->campaign->title }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $sponsorshipRequest->sponsor_email }} · {{ $sponsorshipRequest->event->title }}</p>
                    </div>
                    <x-status-badge :status="$sponsorshipRequest->status" />
                </div>

                @if ($sponsorshipRequest->status === 'agreed')
                    <form method="POST" action="{{ route('ormawa.sponsorship-requests.ongoing', $sponsorshipRequest) }}" class="mt-4">
                        @csrf
                        <button class="primary-button">Mulai kemitraan</button>
                    </form>
                @elseif ($sponsorshipRequest->status === 'ongoing')
                    <form method="POST" action="{{ route('ormawa.sponsorship-requests.completed', $sponsorshipRequest) }}" class="mt-4">
                        @csrf
                        <button class="primary-button">Tandai selesai</button>
                        <p class="mt-2 text-xs text-slate-500">Selesaikan setelah mengunggah LPJ atau PoP yang terhubung.</p>
                    </form>
                @endif

                <div class="mt-6 rounded-xl bg-slate-50 p-3 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    Kedua pihak perlu menyetujui versi terms yang sama agar status berubah menjadi <strong>Disepakati</strong>.
                </div>
                <div class="mt-4 space-y-4">
                    @foreach ($sponsorshipRequest->offerVersions as $offer)
                        <article class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">
                            <div class="flex justify-between gap-3">
                                <h3 class="font-bold">Versi {{ $offer->version }} · {{ $offer->proposer_type === 'ormawa' ? 'Penawaran Ormawa' : 'Counter-offer sponsor' }}</h3>
                                <span class="shrink-0 text-xs text-slate-500">{{ $offer->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <p class="mt-2 text-xl font-bold text-violet-600">{{ $offer->amount ? 'Rp '.number_format((float) $offer->amount, 0, ',', '.') : 'Nilai dukungan fleksibel' }}</p>
                            <x-rich-text :content="$offer->note" class="mt-2 text-sm text-slate-600 dark:text-slate-300" />
                            <p class="mt-3 text-xs text-slate-500">Yang menyetujui versi ini: {{ $offer->approvals->pluck('approver_type')->unique()->map(fn ($type) => $type === 'ormawa' ? 'Ormawa' : 'Sponsor')->implode(', ') ?: 'Belum ada' }}</p>

                            @if ($sponsorshipRequest->status !== 'agreed' && ! $offer->approvals->contains('approver_type', 'ormawa'))
                                <form method="POST" action="{{ route('ormawa.sponsorship-requests.approve', [$sponsorshipRequest, $offer]) }}" class="mt-4">
                                    @csrf
                                    <label class="flex items-center gap-2 text-sm">
                                        <input required type="checkbox" name="approved" value="1">
                                        Saya menyetujui terms versi {{ $offer->version }}.
                                    </label>
                                    <button class="primary-button mt-3">Setujui versi {{ $offer->version }}</button>
                                </form>
                            @endif
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="surface-card">
                <h3 class="font-bold">Percakapan dengan sponsor</h3>
                <div class="mt-4 space-y-3">
                    @forelse ($sponsorshipRequest->messages as $message)
                        <div class="rounded-xl bg-slate-50 p-3 text-sm dark:bg-slate-800">
                            <p class="font-semibold">{{ $message->sender_type === 'ormawa' ? 'Ormawa' : 'Sponsor' }} <span class="font-normal text-slate-500">· {{ $message->created_at->format('d M Y, H:i') }}</span></p>
                            <x-rich-text :content="$message->body" class="mt-1" />
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada pesan. Gunakan percakapan untuk bertanya atau membahas penawaran dengan sponsor.</p>
                    @endforelse
                </div>

                @if (in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true))
                    <form method="POST" action="{{ route('ormawa.sponsorship-requests.messages', $sponsorshipRequest) }}" class="mt-4 space-y-3 border-t border-slate-100 pt-4 dark:border-slate-800">
                        @csrf
                        <label for="sponsorship-message" class="field-label">Kirim pesan</label>
                        <textarea id="sponsorship-message" name="body" rows="3" maxlength="3000" class="field-input plain-textarea" placeholder="Tulis pertanyaan atau pesan untuk sponsor"></textarea>
                        <x-form-error field="body" />
                        <button type="submit" class="secondary-button">Kirim pesan</button>
                    </form>
                @endif
            </section>
        </div>

        <aside class="space-y-4">
            <section class="surface-card">
                <h3 class="font-bold">Akses sponsor</h3>
                <p class="mt-2 text-sm text-slate-500">Batas respons {{ $sponsorshipRequest->response_due_at->format('d M Y H:i') }}</p>
                @if ($sponsorshipRequest->status === 'draft')
                    <form method="POST" action="{{ route('ormawa.sponsorship-requests.invite', $sponsorshipRequest) }}" class="mt-4">
                        @csrf
                        <button class="primary-button w-full">Kirim undangan</button>
                    </form>
                    <p class="mt-3 text-xs text-slate-500">Undangan dikirim ke email sponsor di atas. Sponsor dapat merespons sampai batas waktu tersebut.</p>
                @elseif (in_array($sponsorshipRequest->status, ['pending', 'negotiating'], true))
                    <form method="POST" action="{{ route('ormawa.sponsorship-requests.magic-link', $sponsorshipRequest) }}" class="mt-4">
                        @csrf
                        <button class="secondary-button w-full">Kirim ulang undangan</button>
                    </form>
                    <p class="mt-3 text-xs text-slate-500">Gunakan jika sponsor belum menerima atau kehilangan tautan. Tautan sebelumnya akan diganti.</p>
                @endif
            </section>

            <section class="rounded-2xl bg-slate-50 p-5 dark:bg-slate-800">
                <h3 class="font-bold">Ringkasan campaign</h3>
                <x-rich-text :content="$sponsorshipRequest->campaign->summary" class="mt-2 text-sm" />
                <a class="mt-3 inline-block text-sm font-semibold text-violet-600" href="{{ route('campaigns.public.show', $sponsorshipRequest->campaign->slug) }}">Buka campaign →</a>
            </section>
        </aside>
    </div>
</main>
@endsection
