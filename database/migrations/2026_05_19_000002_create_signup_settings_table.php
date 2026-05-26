<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signup_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed defaults
        $now = now();
        $defaults = [
            // Task 1 — Nationality eligibility question
            ['key' => 'eligibility_enabled',        'value' => '1'],
            ['key' => 'eligibility_question',        'value' => 'Ngue ke Congolais 242 ?'],
            ['key' => 'eligibility_yes_label',       'value' => 'Oui'],
            ['key' => 'eligibility_no_label',        'value' => 'Non'],
            ['key' => 'eligibility_reject_message',  'value' => 'Thank you for your interest. SouthApp is currently designed for a specific community.'],

            // Task 2 — Cultural onboarding verification
            ['key' => 'onboarding_enabled',          'value' => '1'],
            ['key' => 'onboarding_questions_count',  'value' => '3'],
            ['key' => 'onboarding_passing_score',    'value' => '2'],
            ['key' => 'onboarding_max_attempts',     'value' => '2'],
            ['key' => 'onboarding_fail_message',     'value' => 'We were unable to complete your profile verification. Please contact support if you believe this is an error.'],

            // Task 3 — Phone & WhatsApp validation
            ['key' => 'phone_required',              'value' => '1'],
            ['key' => 'whatsapp_required',           'value' => '1'],
            ['key' => 'allowed_countries',           'value' => 'CG,ZA'],
        ];

        foreach ($defaults as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        DB::table('signup_settings')->insert($defaults);
    }

    public function down(): void
    {
        Schema::dropIfExists('signup_settings');
    }
};
