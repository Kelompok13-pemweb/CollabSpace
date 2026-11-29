<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\OrganizationProfile;
use App\Support\RichText;
use Illuminate\Http\Request;

class OrganizationProfileController extends Controller
{
    public function index()
    {
        $profile = OrganizationProfile::where('user_id', auth()->id())->first();

        return view('ormawa.profile.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'legal_name' => 'required|string|max:255',
            'organization_type' => 'required|string|max:100',
            'campus_unit' => 'required|string|max:255',
            'contact' => 'required|string|max:100',
            'supporting_data' => ['nullable', 'string', 'max:15000', function ($attribute, $value, $fail) { if (RichText::plainLength($value) > 5000) $fail('Data pendukung maksimal 5.000 karakter.'); }],
        ]);

        OrganizationProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()
            ->route('ormawa.profile')
            ->with('success', 'Profil Ormawa berhasil disimpan.');
    }
}
