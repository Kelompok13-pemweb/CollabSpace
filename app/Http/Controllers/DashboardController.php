<?php

namespace App\Http\Controllers;

use App\Exports\DashboardSnapshotExport;
use App\Imports\DashboardPreviewImport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Report;
use App\Models\SponsorshipRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DashboardController extends Controller
{
    private function dashboard(string $role, string $view): View
    {
        return view($view, [
            'roleLabel' => match ($role) {
                'super_admin' => 'Super Admin', 'ormawa' => 'Ormawa', default => 'Sponsor'
            },
            'stats' => match ($role) {
                'super_admin' => [['label' => 'Pengguna aktif', 'value' => '03', 'trend' => 'Akun demo siap digunakan'], ['label' => 'Menunggu verifikasi', 'value' => '00', 'trend' => 'Antrean organisasi'], ['label' => 'Campaign aktif', 'value' => '00', 'trend' => 'Semua organisasi'], ['label' => 'Kemitraan berjalan', 'value' => '00', 'trend' => 'Lintas platform']],
                'ormawa' => [['label' => 'Campaign', 'value' => '00', 'trend' => 'Belum ada campaign'], ['label' => 'Proposal masuk', 'value' => '00', 'trend' => 'Menunggu ditinjau'], ['label' => 'Kemitraan aktif', 'value' => '00', 'trend' => 'Kolaborasi berjalan'], ['label' => 'Dana terkumpul', 'value' => 'Rp0', 'trend' => 'Ringkasan dukungan']],
                default => [['label' => 'Undangan baru', 'value' => '00', 'trend' => 'Perlu ditinjau'], ['label' => 'Proposal aktif', 'value' => '00', 'trend' => 'Dari organisasi'], ['label' => 'Kemitraan berjalan', 'value' => '00', 'trend' => 'Kolaborasi aktif'], ['label' => 'Total dukungan', 'value' => 'Rp0', 'trend' => 'Tahun ini']],
            },
            'chartSeries' => [12, 19, 14, 24, 18, 30, 27],
        ]);
    }

    public function admin(): View
    {
        return $this->dashboard('super_admin', 'admin.dashboard');
    }

    public function ormawa(): View
    {
        return $this->dashboard('ormawa', 'ormawa.dashboard');
    }

    public function sponsor(): View
    {
        $requests = SponsorRegisteredController::sponsorRequests(request()->user());
        $pendingCount = (clone $requests)->whereIn('status', ['pending', 'negotiating'])->count();
        $partnershipCount = (clone $requests)->whereIn('status', ['agreed', 'ongoing'])->count();
        $completedCount = (clone $requests)->where('status', 'completed')->count();
        $reportCount = Report::query()->whereIn('sponsorship_request_id', (clone $requests)->whereIn('status', ['ongoing', 'completed'])->select('id'))->count();
        $latestInvitations = (clone $requests)->whereIn('status', ['pending', 'negotiating'])->with(['campaign:id,title', 'event:id,title'])->latest()->limit(5)->get();
        $latestPartnerships = (clone $requests)->whereIn('status', ['agreed', 'ongoing', 'completed'])->with(['campaign:id,title', 'event:id,title'])->latest('updated_at')->limit(5)->get();

        return view('sponsor.dashboard', [
            'roleLabel' => 'Sponsor',
            'stats' => [
                ['label' => 'Undangan perlu ditinjau', 'value' => $pendingCount, 'trend' => 'Pending dan Negotiating'],
                ['label' => 'Kemitraan aktif', 'value' => $partnershipCount, 'trend' => 'Agreed dan Ongoing'],
                ['label' => 'Kemitraan selesai', 'value' => $completedCount, 'trend' => 'Tercatat Completed'],
                ['label' => 'Dokumen laporan', 'value' => $reportCount, 'trend' => 'LPJ dan bukti promosi'],
            ],
            'chartSeries' => [0, 0, 0, 0, 0, 0, 0],
            'latestInvitations' => $latestInvitations,
            'latestPartnerships' => $latestPartnerships,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'min:10', 'confirmed'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = bcrypt($data['password']);
        }

        $user->update($updateData);

        return back()->with('status', 'Profil kamu berhasil diperbarui! 🎉');
    }

    public function exportPdf()
    {
        return Pdf::loadView('exports.dashboard', ['user' => request()->user(), 'createdAt' => now()])
            ->download('collabspace-ringkasan.pdf');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new DashboardSnapshotExport(request()->user()->getRoleNames()->implode(', ')), 'collabspace-ringkasan.xlsx');
    }

    public function importExcel(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        $import = new DashboardPreviewImport;
        Excel::import($import, $request->file('file'));

        return back()->with('status', 'File berhasil dibaca sebagai pratinjau ('.$import->rowCount.' baris). Belum ada data modul yang diubah.');
    }
}
