<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('to_address')->index();
            $table->string('to_name')->nullable();
            $table->string('from_address')->nullable();
            $table->string('from_name')->nullable();
            $table->string('subject')->nullable();
            $table->string('mailer', 50)->nullable();
            $table->string('status', 20)->default('queued')->index();   // queued, sent, failed
            $table->text('error')->nullable();
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->json('headers')->nullable();
            $table->json('meta')->nullable();
            $table->unsignedInteger('size_bytes')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_logs');
    }
};
