<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Notification;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cegah semua notifikasi berkanal email terkirim sungguhan selama proses seeding.
        Notification::fake();

        // Jalankan modul berurutan agar setiap relasi sudah memiliki data induk.
        $this->call([
            RoleAndUserSeeder::class,
            OrganizationSeeder::class,
            EventAndCampaignSeeder::class,
            SponsorshipSeeder::class,
            ReportAndAuditLogSeeder::class,
        ]);
    }
}
