<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationVerification;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganizationVerificationController extends Controller
{
    public function index()
    {
        $verifications = OrganizationVerification::with('organizationProfile')
            ->latest()
            ->get();

        return view('admin.verification.index', compact('verifications'));
    }

    public function approve($id)
    {
        $verification = OrganizationVerification::findOrFail($id);

        $verification->update([
            'status' => 'approved',
            'verification_notes' => null,
            'verified_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Organisasi berhasil diverifikasi.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'verification_notes' => ['required', 'string', 'max:4000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 1000) $fail('Catatan verifikasi maksimal 1.000 karakter.'); }],
        ]);

        $verification = OrganizationVerification::findOrFail($id);

        $verification->update([
            'status' => 'rejected',
            'verification_notes' => $request->verification_notes,
            'verified_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    public function requestRevision(Request $request, $id)
    {
        $request->validate([
            'verification_notes' => ['required', 'string', 'max:4000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 1000) $fail('Catatan verifikasi maksimal 1.000 karakter.'); }],
        ]);

        $verification = OrganizationVerification::findOrFail($id);

        $verification->update([
            'status' => 'revision_requested',
            'verification_notes' => $request->verification_notes,
            'verified_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    public function downloadDocument($id)
    {
    $verification = OrganizationVerification::findOrFail($id);

    if (!$verification->document_path) {
        abort(404, 'Dokumen tidak ditemukan.');
    }

    if (!Storage::disk('local')->exists($verification->document_path)) {
        abort(404, 'File tidak tersedia.');
    }

    return Storage::disk('local')->download(
        $verification->document_path
    );
    }
}
