<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained()->onDelete('cascade');
            $table->enum('device_type', ['desktop', 'tablet', 'mobile', 'all'])->default('all');
            $table->string('image_path');
            $table->string('alt_text')->nullable();
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->integer('file_size')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            
            $table->index('ad_id');
            $table->index('device_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_assets');
    }
};
