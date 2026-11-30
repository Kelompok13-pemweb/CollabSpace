<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', 'sponsor')->where('guard_name', 'web'))
            ->whereNotNull('email_verified_at')
            ->where('account_status', User::ACCOUNT_PENDING)
            ->update(['account_status' => User::ACCOUNT_ACTIVE]);
    }

    public function down(): void
    {
        // Do not revert account approvals when rolling back unrelated migrations.
    }
};
