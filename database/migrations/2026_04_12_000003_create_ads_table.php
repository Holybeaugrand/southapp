<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advertiser_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('campaign_name')->nullable();
            $table->string('headline')->nullable();
            $table->text('description')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('cta_url')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('internal_link')->nullable();
            $table->enum('type', ['banner', 'card', 'sponsored_listing', 'featured_business', 'promotional'])->default('banner');
            $table->integer('priority')->default(0);
            $table->enum('status', ['draft', 'active', 'paused', 'scheduled', 'expired', 'archived'])->default('draft');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->text('notes')->nullable();
            $table->integer('impressions')->default(0);
            $table->integer('clicks')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('status');
            $table->index('advertiser_id');
            $table->index('priority');
            $table->index(['starts_at', 'ends_at']);
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
