<?php

namespace Database\Seeders;

use App\Models\OrganizationProfile;
use App\Models\OrganizationVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@collabspace.test')->firstOrFail();
        $organizations = [
            [
                'email' => 'ormawa@collabspace.test',
                'legal_name' => 'BEM KM IPB University',
                'organization_type' => 'Badan Eksekutif Mahasiswa',
                'campus_unit' => 'Institut Pertanian Bogor',
                'contact' => '+62 812-0000-1001',
                'supporting_data' => 'Organisasi mahasiswa tingkat universitas yang menyelenggarakan program kolaborasi kampus.',
                'status' => OrganizationVerification::STATUS_APPROVED,
                'notes' => null,
                'reviewed' => true,
            ],
            [
                'email' => 'ormawa.pending@collabspace.test',
                'legal_name' => 'Himpunan Mahasiswa Komputer',
                'organization_type' => 'Himpunan Mahasiswa',
                'campus_unit' => 'Departemen Ilmu Komputer',
                'contact' => '+62 812-0000-1002',
                'supporting_data' => 'Himpunan mahasiswa yang menaungi kegiatan akademik dan pengembangan teknologi.',
                'status' => OrganizationVerification::STATUS_PENDING,
                'notes' => null,
                'reviewed' => false,
            ],
            [
                'email' => 'ormawa.revisi@collabspace.test',
                'legal_name' => 'UKM Musik & Seni',
                'organization_type' => 'Unit Kegiatan Mahasiswa',
                'campus_unit' => 'Direktorat Kemahasiswaan IPB University',
                'contact' => '+62 812-0000-1003',
                'supporting_data' => 'Unit kegiatan mahasiswa untuk musik, seni pertunjukan, dan kreativitas kampus.',
                'status' => OrganizationVerification::STATUS_REVISION_REQUESTED,
                'notes' => 'Mohon unggah SK kepengurusan terbaru dan samakan nama legal organisasi dengan dokumen resmi.',
                'reviewed' => true,
            ],
        ];

        foreach ($organizations as $organization) {
            // Siapkan dokumen SK PDF privat agar pratinjau verifikasi tidak 404.
            $documentPath = 'verifications/demo-sk-'.str($organization['email'])->before('@')->replace('.', '-').'.pdf';
            Storage::disk('local')->put($documentPath, DemoFileFactory::pdf('SK Organisasi - '.$organization['legal_name']));

            // Perbarui profil berdasarkan pemilik supaya seeding bisa diulang.
            $profile = OrganizationProfile::updateOrCreate(
                ['user_id' => User::where('email', $organization['email'])->value('id')],
                collect($organization)->only(['legal_name', 'organization_type', 'campus_unit', 'contact', 'supporting_data'])->all(),
            );

            // Atur variasi status tinjauan admin untuk kebutuhan demo setiap role.
            $profile->verification()->updateOrCreate(
                ['organization_profile_id' => $profile->id],
                [
                    'campus_email' => $organization['email'],
                    'document_path' => $documentPath,
                    'status' => $organization['status'],
                    'verification_notes' => $organization['notes'],
                    'verified_by' => $organization['reviewed'] ? $admin->id : null,
                    'reviewed_at' => $organization['reviewed'] ? now()->subDays(2) : null,
                ],
            );
        }
    }
}
