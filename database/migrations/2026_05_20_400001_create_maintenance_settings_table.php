<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false);
            $table->string('template', 30)->default('countdown');
            $table->string('title', 200)->default("We'll Be Back Soon");
            $table->text('message')->nullable();
            $table->timestamp('expected_back_at')->nullable();
            $table->string('contact_email', 200)->nullable();
            $table->boolean('show_countdown')->default(true);
            $table->text('allowed_ips')->nullable();
            $table->string('bg_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_settings');
    }
};
