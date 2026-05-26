<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_slots', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('page')->nullable();
            $table->string('position')->nullable();
            $table->text('description')->nullable();
            $table->enum('type', ['banner', 'card', 'inline', 'sidebar', 'hero', 'footer', 'sponsored'])->default('banner');
            $table->integer('max_ads')->default(1);
            $table->boolean('allow_rotation')->default(false);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            
            $table->index('code');
            $table->index('status');
            $table->index(['page', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_slots');
    }
};
