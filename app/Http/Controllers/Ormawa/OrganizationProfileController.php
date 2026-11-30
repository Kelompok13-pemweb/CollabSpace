<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrganizationProfileRequest;
use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use Illuminate\Support\Facades\DB;

class OrganizationProfileController extends Controller
{
    public function index()
    {
        // Muat status terakhir agar pemilik profil memahami posisi pengajuannya.
        $profile = OrganizationProfile::with('verification')->where('user_id', auth()->id())->first();

        return view('ormawa.profile.index', compact('profile'));
    }

    public function store(StoreOrganizationProfileRequest $request)
    {
        // Simpan profil dan sinkronkan antrean verifikasi dalam satu transaksi.
        DB::transaction(function () use ($request) {
            $profile = OrganizationProfile::updateOrCreate(
                ['user_id' => $request->user()->id],
                $request->validated()
            );

            // Profil baru atau yang diminta revisi otomatis kembali ke antrean admin.
            $verification = $profile->verification()->first();
            if (! $verification || $verification->status === OrganizationVerification::STATUS_REVISION_REQUESTED) {
                $profile->verification()->updateOrCreate(
                    ['organization_profile_id' => $profile->id],
                    ['status' => OrganizationVerification::STATUS_PENDING, 'verification_notes' => null, 'reviewed_at' => null, 'verified_by' => null]
                );
            }
        });

        return redirect()
            ->route('ormawa.profile')
            ->with('success', 'Profil Ormawa berhasil disimpan.');
    }
}
