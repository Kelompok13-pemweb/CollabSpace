<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use Illuminate\Http\Request;

class OrganizationVerificationController extends Controller
{
    public function index()
    {
        $profile = OrganizationProfile::where('user_id', auth()->id())->first();

        if (! $profile) {
            return redirect()->route('ormawa.profile')
                ->with('error', 'Lengkapi profil organisasi terlebih dahulu.');
        }

        $verification = $profile->verification;

        return view('ormawa.verification.index', compact('profile', 'verification'));
    }

    public function store(Request $request)
    {
        $profile = OrganizationProfile::where('user_id', auth()->id())->first();

        if (! $profile) {
            return redirect()->route('ormawa.profile')
                ->with('error', 'Lengkapi profil organisasi terlebih dahulu.');
        }

        $request->validate([
            'campus_email' => 'nullable|email|required_without:document',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120|required_without:campus_email',
        ]);

        if ($profile->verification?->status === 'approved') {
            return back()->with('error', 'Organisasi sudah terverifikasi.');
        }

        $verification = $profile->verification;

        $data = [
            'campus_email' => $request->campus_email,
            'status' => 'pending',
            'verification_notes' => null,
            'verified_by' => null,
            'reviewed_at' => null,
        ];

        if ($request->hasFile('document')) {
            $data['document_path'] = $request->file('document')
                ->store('verification-documents', 'local');
        }

        OrganizationVerification::updateOrCreate(
            ['organization_profile_id' => $profile->id],
            $data
        );

        return redirect()
            ->route('ormawa.verification')
            ->with('success', 'Pengajuan verifikasi berhasil dikirim.');
    }
}
