<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_verifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('organization_profile_id')
                  ->unique()
                  ->constrained('organization_profiles')
                  ->cascadeOnDelete();

            $table->string('campus_email')->nullable();
            $table->string('document_path')->nullable();

            $table->string('status')->default('pending');

            $table->text('verification_notes')->nullable();

            $table->foreignId('verified_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_verifications');
    }
};