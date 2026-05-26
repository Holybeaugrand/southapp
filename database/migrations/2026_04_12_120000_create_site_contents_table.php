<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();             // e.g. "hero.title", "footer.logo"
            $table->string('section', 60);               // e.g. "hero", "branding", "cta", "footer"
            $table->string('label');                      // Human-friendly label for admin
            $table->string('type', 30)->default('text');  // text, textarea, html, image, color, url, json
            $table->longText('value')->nullable();        // Current published value
            $table->longText('draft_value')->nullable();  // Pending draft value
            $table->longText('default_value')->nullable();// Factory default for reset
            $table->json('meta')->nullable();             // Extra config: placeholder, help text, constraints
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('site_content_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_content_id')->constrained()->cascadeOnDelete();
            $table->longText('value');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_content_versions');
        Schema::dropIfExists('site_contents');
    }
};
