<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable()->after('phone');
            $table->timestamp('onboarding_verified_at')->nullable()->after('phone_verified_at');
        });

        // Backward compatibility: existing users have already passed onboarding
        DB::table('users')->whereNull('onboarding_verified_at')->update([
            'onboarding_verified_at' => DB::raw('created_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'onboarding_verified_at']);
        });
    }
};
