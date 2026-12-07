<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use App\Models\User;
use App\Notifications\OrganizationVerificationUpdatedNotification;
use App\Rules\MaxPlainTextLength;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
// use Illuminate\Filesystem\FilesystemAdapter;
// use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganizationVerificationController extends Controller
{
    // ====================== Daftar akun Ormawa untuk ditinjau ======================
    public function index(Request $request)
    {
        // Mulai dari seluruh akun Ormawa agar profil yang belum dibuat tetap terlihat.
        $organizations = User::role('ormawa')
            ->with('organizationProfile.verification')
            ->when($request->filled('search'), function ($query) use ($request) {
                // Cari berdasarkan identitas akun maupun data profil organisasi.
                $term = trim($request->string('search')->toString());
                $query->where(function ($search) use ($term) {
                    $search->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhereHas('organizationProfile', function ($profile) use ($term) {
                            $profile->where('legal_name', 'like', "%{$term}%")
                                ->orWhere('campus_unit', 'like', "%{$term}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                // Status incomplete mewakili akun yang belum mempunyai profil.
                if ($request->input('status') === 'incomplete') {
                    $query->whereDoesntHave('organizationProfile.verification');
                } else {
                    $query->whereHas('organizationProfile.verification', fn ($verification) => $verification->where('status', $request->input('status'))
                    );
                }
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.verification.index', compact('organizations'));
    }

    // ====================== Setujui profil organisasi ======================
    public function approve(int $id, AuditLogService $auditLogs)
    {
        // Pastikan aksi hanya berlaku untuk akun yang memang berperan sebagai Ormawa.
        $user = User::role('ormawa')->with('organizationProfile.verification')->findOrFail($id);

        // Buat profil minimum bila admin menyetujui akun sebelum profilnya diisi.
        $verification = DB::transaction(function () use ($user, $auditLogs) {
            $profile = OrganizationProfile::firstOrCreate(
                ['user_id' => $user->id],
                ['legal_name' => $user->name, 'organization_type' => 'Belum diisi', 'campus_unit' => 'Belum diisi', 'contact' => $user->email]
            );
            $verification = OrganizationVerification::updateOrCreate(
                ['organization_profile_id' => $profile->id],
                ['status' => OrganizationVerification::STATUS_APPROVED, 'verification_notes' => null, 'verified_by' => auth()->id(), 'reviewed_at' => now()]
            );

            // Akun baru aktif setelah admin menyetujui verifikasi.
            $user->update(['account_status' => User::ACCOUNT_ACTIVE]);
            $auditLogs->record('organization_verification_approved', $verification, [], ['status' => $verification->status]);

            return $verification;
        });

        // Beri tahu pemilik akun setelah perubahan tersimpan.
        $user->notify(new OrganizationVerificationUpdatedNotification($verification));

        return back()->with('success', 'Organisasi berhasil diverifikasi dan akunnya diaktifkan.');
    }

    // ====================== Tolak pengajuan verifikasi ======================
    public function reject(Request $request, int $id, AuditLogService $auditLogs)
    {
        return $this->review($request, $id, OrganizationVerification::STATUS_REJECTED, $auditLogs);
    }

    // ====================== Minta Ormawa memperbaiki profil ======================
    public function requestRevision(Request $request, int $id, AuditLogService $auditLogs)
    {
        return $this->review($request, $id, OrganizationVerification::STATUS_REVISION_REQUESTED, $auditLogs);
    }

    // ====================== Simpan hasil tinjauan admin ======================
    private function review(Request $request, int $id, string $status, AuditLogService $auditLogs)
    {
        // Alasan wajib agar Ormawa tahu bagian yang perlu diperbaiki.
        $validated = $request->validate([
            'verification_notes' => ['required', 'string', 'max:4000', new MaxPlainTextLength(1000, 'Catatan verifikasi')],
        ], ['verification_notes.required' => 'Catatan atau alasan wajib diisi.']);

        // Ambil akun target beserta relasi yang mungkin belum tersedia.
        $user = User::role('ormawa')->with('organizationProfile.verification')->findOrFail($id);

        // Pastikan relasi profil dan verifikasi tersedia sebelum status diubah.
        $verification = DB::transaction(function () use ($user, $status, $validated, $auditLogs) {
            $profile = OrganizationProfile::firstOrCreate(
                ['user_id' => $user->id],
                ['legal_name' => $user->name, 'organization_type' => 'Belum diisi', 'campus_unit' => 'Belum diisi', 'contact' => $user->email]
            );
            $verification = OrganizationVerification::updateOrCreate(
                ['organization_profile_id' => $profile->id],
                ['status' => $status, 'verification_notes' => $validated['verification_notes'], 'verified_by' => auth()->id(), 'reviewed_at' => now()]
            );
            $auditLogs->record('organization_verification_'.$status, $verification, [], ['status' => $status, 'notes' => $validated['verification_notes']]);

            return $verification;
        });

        // Kirim pemberitahuan setelah transaksi berhasil disimpan.
        $user->notify(new OrganizationVerificationUpdatedNotification($verification));

        $message = $status === OrganizationVerification::STATUS_REJECTED
            ? 'Pengajuan berhasil ditolak.'
            : 'Permintaan revisi berhasil dikirim.';

        return back()->with('success', $message);
    }

    // ====================== Pratinjau dokumen verifikasi ======================
    public function downloadDocument(int $id)
    {
        // Parameter rute adalah ID akun agar tetap konsisten dengan halaman daftar.
        $user = User::role('ormawa')->with('organizationProfile.verification')->findOrFail($id);
        $path = $user->organizationProfile?->verification?->document_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Dokumen tidak ditemukan.');

        return Storage::disk('local')->response($path);
    }
}
