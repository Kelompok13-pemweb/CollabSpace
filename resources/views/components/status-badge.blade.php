@props(['status' => 'pending'])
@php($styles = [
    'active' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-emerald-600/20 dark:ring-emerald-500/30',
    'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 ring-amber-600/20 dark:ring-amber-500/30',
    'pending_review' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 ring-amber-600/20 dark:ring-amber-500/30',
    'revision_requested' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/60 dark:text-orange-300 ring-orange-600/20 dark:ring-orange-500/30',
    'suspended' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 ring-rose-600/20 dark:ring-rose-500/30',
    'approved' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-emerald-600/20 dark:ring-emerald-500/30',
    'rejected' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 ring-rose-600/20 dark:ring-rose-500/30',
    'archived' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 ring-slate-500/20 dark:ring-slate-700',
    'agreed' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 ring-indigo-600/20 dark:ring-indigo-500/30',
    'ongoing' => 'bg-sky-50 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300 ring-sky-600/20 dark:ring-sky-500/30',
    'completed' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 ring-emerald-600/20 dark:ring-emerald-500/30',
    'negotiating' => 'bg-violet-50 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300 ring-violet-600/20 dark:ring-violet-500/30',
    'expired' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 ring-slate-500/20 dark:ring-slate-700',
])
@php($labels = ['active' => 'Aktif', 'pending' => 'Menunggu', 'pending_review' => 'Menunggu review', 'incomplete' => 'Belum lengkap', 'revision_requested' => 'Perlu revisi', 'suspended' => 'Ditangguhkan', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'agreed' => 'Disepakati', 'ongoing' => 'Berjalan', 'completed' => 'Selesai', 'negotiating' => 'Negosiasi', 'expired' => 'Kedaluwarsa', 'draft' => 'Draf', 'archived' => 'Diarsipkan'])
<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $styles[$status] ?? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 ring-slate-500/20 dark:ring-slate-700']) }}>{{ $labels[$status] ?? str($status)->replace('_', ' ') }}</span>
