<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Disiapkan untuk integrasi dengan modul Sponsorship Request milik Orang 4.
            // Foreign key akan ditambahkan setelah struktur tabel request disepakati.
            $table->unsignedBigInteger('sponsorship_request_id')->nullable()->index();
            $table->string('type', 20); // lpj atau pop
            $table->string('category', 100);
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->string('disk')->default('local');
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->timestamps();

            $table->index(['campaign_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
