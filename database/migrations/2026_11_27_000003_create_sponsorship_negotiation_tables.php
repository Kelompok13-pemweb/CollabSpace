<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sponsorship_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('sponsor_name');
            $table->string('contact_name')->nullable();
            $table->string('sponsor_email');
            $table->text('invitation_message')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('response_due_at')->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('sponsorship_offer_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsorship_request_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->foreignId('proposed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('proposer_type');
            $table->decimal('amount', 15, 2)->nullable();
            $table->json('terms')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['sponsorship_request_id', 'version']);
        });

        Schema::create('sponsorship_magic_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsorship_request_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            $table->index(['sponsorship_request_id', 'revoked_at']);
        });

        Schema::create('sponsorship_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sponsorship_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_type');
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('sponsorship_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_version_id')->constrained('sponsorship_offer_versions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('approver_type');
            $table->string('approver_name');
            $table->string('approver_email')->nullable();
            $table->timestamp('approved_at');
            $table->timestamps();
            $table->unique(['offer_version_id', 'approver_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sponsorship_approvals');
        Schema::dropIfExists('sponsorship_messages');
        Schema::dropIfExists('sponsorship_magic_links');
        Schema::dropIfExists('sponsorship_offer_versions');
        Schema::dropIfExists('sponsorship_requests');
    }
};
