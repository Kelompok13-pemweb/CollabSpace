<div class="mb-6" data-animate>
    <div>
        <div class="inline-flex items-center gap-2 rounded-full bg-[#6C63FF]/10 px-3 py-1.5 text-xs font-semibold text-[#6C63FF] dark:text-[#A5A0FF]">
            Ruang kerja {{ $roleLabel }}
        </div>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800 dark:text-white sm:text-3xl">{{ $heading }}</h1>
        <p class="mt-1.5 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
    </div>
</div>

{{-- Status verifikasi membantu Ormawa mengetahui langkah berikutnya. --}}
@if (($roleLabel ?? null) === 'Ormawa')
    @php
        $verificationStatus = $organizationVerification?->status ?? 'incomplete';
    @endphp
    <section class="mb-5 rounded-2xl border p-4 {{ $verificationStatus === 'approved' ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-900 dark:bg-emerald-950/30' : 'border-amber-200 bg-amber-50 dark:border-amber-900 dark:bg-amber-950/30' }}">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-semibold text-slate-800 dark:text-white">
                    Status verifikasi:
                    @if ($verificationStatus === 'approved') Disetujui
                    @elseif ($verificationStatus === 'revision_requested') Perlu revisi
                    @elseif ($verificationStatus === 'pending') Menunggu Verifikasi Admin
                    @elseif ($verificationStatus === 'rejected') Ditolak
                    @else Profil belum lengkap
                    @endif
                </p>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $organizationVerification?->verification_notes ?: 'Lengkapi profil organisasi agar admin dapat meninjau pengajuan.' }}</p>
            </div>
            @if ($verificationStatus !== 'approved')
                <button class="secondary-button" type="button" onclick="openProfileModal()">Lengkapi data</button>
            @endif
        </div>
    </section>
@endif

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-animate>
    @php
        $colors = [
            ['bg' => 'bg-[#6C63FF]/10', 'text' => 'text-[#6C63FF] dark:text-[#A5A0FF]', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>'],
            ['bg' => 'bg-[#339AF0]/10', 'text' => 'text-[#339AF0] dark:text-[#74C0FC]', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>'],
            ['bg' => 'bg-[#51CF66]/10', 'text' => 'text-[#51CF66] dark:text-[#69DB7C]', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'],
            ['bg' => 'bg-[#FFA94D]/10', 'text' => 'text-[#FFA94D] dark:text-[#FFD43B]', 'icon' => '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'],
        ];
    @endphp
    @foreach ($stats as $stat)
        <article class="surface-card">
            <div class="flex items-start justify-between">
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $colors[$loop->index]['bg'] }} {{ $colors[$loop->index]['text'] }}">{!! $colors[$loop->index]['icon'] !!}</span>
            </div>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-800 dark:text-white">{{ $stat['value'] }}</p>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ $stat['trend'] }}</p>
        </article>
    @endforeach
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[1.5fr_1fr]" data-animate>
    <x-chart-card id="activity-chart" title="Aktivitas kolaborasi" subtitle="Jumlah perubahan yang tercatat" :series="$chartSeries" :labels="$activityLabels" :period="$activityPeriod" />
    <div class="surface-card">
        <div class="flex items-start justify-between">
            <div>
                <h2 class="font-bold text-slate-800 dark:text-white">Status akun</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Status akses workspace kamu</p>
            </div>
            <x-status-badge :status="auth()->user()->account_status" />
        </div>
        <div class="mt-5 rounded-xl bg-[#FAFBFF] dark:bg-[#1E293B] p-4">
            <p class="text-sm font-semibold text-slate-800 dark:text-white"><x-ui-icon name="check" class="mr-1 inline h-4 w-4 text-emerald-600" /><span>{{ $accountStatus === 'active' ? 'Akun dapat menggunakan fitur sesuai peran dan izin yang diberikan.' : 'Beberapa fitur mungkin belum tersedia sampai status akun berubah.' }}</span></p>
        </div>
        <div class="mt-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800 pt-3.5 text-sm">
            <span class="text-slate-500 dark:text-slate-400">Verifikasi email</span>
            <span class="font-medium {{ $emailVerified ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">{{ $emailVerified ? 'Terverifikasi' : 'Belum diverifikasi' }}</span>
        </div>
    </div>
</section>

<section class="mt-5 grid gap-5 xl:grid-cols-[1.5fr_1fr]" data-animate>
    <div class="surface-card">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800 dark:text-white">Aktivitas terbaru</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pembaruan di workspace kamu</p>
            </div>
        </div>
        @forelse($recentActivity as $activity)
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 py-3 last:border-0 dark:border-slate-800">
                <div class="min-w-0"><p class="text-sm font-semibold text-slate-800 dark:text-slate-100">{{ str($activity->action)->replace('_', ' ')->headline() }}</p><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $activity->user?->name ?? 'Pengguna dihapus' }}@if($activity->auditable_type) · {{ class_basename($activity->auditable_type) }} #{{ $activity->auditable_id }}@endif</p></div>
                <time class="shrink-0 text-xs text-slate-400" datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->diffForHumans() }}</time>
            </div>
        @empty
            <x-empty-state title="Belum ada aktivitas" description="Riwayat perubahan akan tampil setelah aktivitas dicatat oleh sistem." />
        @endforelse
    </div>
    @include('dashboards.data-summary')
</section>
