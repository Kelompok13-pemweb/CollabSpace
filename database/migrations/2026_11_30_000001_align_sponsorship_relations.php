<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Historical reports may contain stale ids from before the relationship
        // was enforced; preserve those reports while removing invalid references.
        \Illuminate\Support\Facades\DB::table('reports')
            ->whereNotNull('sponsorship_request_id')
            ->whereNotIn('sponsorship_request_id', \Illuminate\Support\Facades\DB::table('sponsorship_requests')->select('id'))
            ->update(['sponsorship_request_id' => null]);

        Schema::table('sponsorship_requests', function (Blueprint $table) {
            $table->dropForeign(['event_id']);
            $table->dropForeign(['campaign_id']);
            $table->foreignId('sponsor_user_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->foreign('event_id')->references('id')->on('events')->restrictOnDelete();
            $table->foreign('campaign_id')->references('id')->on('campaigns')->restrictOnDelete();
        });
        Schema::table('reports', function (Blueprint $table) {
            $table->foreign('sponsorship_request_id')->references('id')->on('sponsorship_requests')->nullOnDelete();
        });
        \App\Models\SponsorshipRequest::query()->whereNull('sponsor_user_id')->orderBy('id')->each(function ($request) {
            $request->update(['sponsor_user_id' => \App\Models\User::whereRaw('LOWER(email) = ?', [mb_strtolower($request->sponsor_email)])->value('id')]);
        });
    }
    public function down(): void
    {
        Schema::table('reports', fn (Blueprint $table) => $table->dropForeign(['sponsorship_request_id']));
        Schema::table('sponsorship_requests', function (Blueprint $table) {
            $table->dropForeign(['event_id']); $table->dropForeign(['campaign_id']); $table->dropConstrainedForeignId('sponsor_user_id');
            $table->foreign('event_id')->references('id')->on('events')->cascadeOnDelete();
            $table->foreign('campaign_id')->references('id')->on('campaigns')->cascadeOnDelete();
        });
    }
};
