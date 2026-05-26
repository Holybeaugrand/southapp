<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badge_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // e.g. "Verified Individual"
            $table->string('slug')->unique();          // e.g. "verified-individual"
            $table->string('icon', 80);                // Bootstrap icon class e.g. "bi-patch-check-fill"
            $table->string('color', 20);               // Hex color e.g. "#1D9BF0"
            $table->string('bg_color', 20);            // Background color e.g. "#E8F5FD"
            $table->text('description')->nullable();   // Admin-facing description
            $table->string('label');                    // Public display label e.g. "Verified"
            $table->unsignedSmallInteger('priority')->default(0); // Higher = more prominent
            $table->boolean('is_active')->default(true);
            $table->boolean('is_public')->default(true);          // Show on profiles/listings
            $table->boolean('requires_approval')->default(true);  // Needs admin approval
            $table->boolean('show_on_listings')->default(true);
            $table->boolean('show_on_profile')->default(true);
            $table->boolean('show_on_card')->default(false);      // Show on listing cards
            $table->timestamps();
        });

        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['pending', 'active', 'revoked'])->default('active');
            $table->text('admin_note')->nullable();
            $table->text('revoke_reason')->nullable();
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'badge_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('badge_types');
    }
};
