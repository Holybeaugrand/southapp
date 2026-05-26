<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Enterprise DB optimisation: targeted index additions on
 * frequently queried columns that are currently unindexed.
 * Every operation is addIfNotExists-safe and rollback-compatible.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── cache: expiration index for garbage-collection queries ────────────
        if (Schema::hasTable('cache') && !$this->hasIndex('cache', 'cache_expiration_index')) {
            Schema::table('cache', function (Blueprint $table) {
                $table->index('expiration', 'cache_expiration_index');
            });
        }

        // ── splash_configs: compound (is_active, created_at) for ordered queries
        if (Schema::hasTable('splash_configs') && !$this->hasIndex('splash_configs', 'splash_configs_active_created_index')) {
            Schema::table('splash_configs', function (Blueprint $table) {
                $table->index(['is_active', 'created_at'], 'splash_configs_active_created_index');
            });
        }

        // ── onboarding_sessions: (user_id, created_at) for attempt counting ──
        if (Schema::hasTable('onboarding_sessions') && !$this->hasIndex('onboarding_sessions', 'onboarding_sessions_user_created_index')) {
            Schema::table('onboarding_sessions', function (Blueprint $table) {
                $table->index(['user_id', 'created_at'], 'onboarding_sessions_user_created_index');
            });
        }

        // ── seller_profiles: is_verified for marketplace trust queries ────────
        if (Schema::hasTable('seller_profiles') && !$this->hasIndex('seller_profiles', 'seller_profiles_is_verified_index')) {
            Schema::table('seller_profiles', function (Blueprint $table) {
                $table->index('is_verified', 'seller_profiles_is_verified_index');
            });
        }

        // ── inquiries: (receiver_id, created_at) for inbox loading ───────────
        if (Schema::hasTable('inquiries') && !$this->hasIndex('inquiries', 'inquiries_receiver_created_index')) {
            Schema::table('inquiries', function (Blueprint $table) {
                $table->index(['receiver_id', 'created_at'], 'inquiries_receiver_created_index');
            });
        }

        // ── listing_images: sort_order for ordered image fetching ─────────────
        if (Schema::hasTable('listing_images') && !$this->hasIndex('listing_images', 'listing_images_listing_sort_index')) {
            Schema::table('listing_images', function (Blueprint $table) {
                $table->index(['listing_id', 'sort_order'], 'listing_images_listing_sort_index');
            });
        }

        // ── pwa_settings: already has unique key index on `key` — no action needed

        // ── theme_settings / signup_settings: key-value stores — already indexed
    }

    public function down(): void
    {
        $drops = [
            'cache'               => 'cache_expiration_index',
            'splash_configs'      => 'splash_configs_active_created_index',
            'onboarding_sessions' => 'onboarding_sessions_user_created_index',
            'seller_profiles'     => 'seller_profiles_is_verified_index',
            'inquiries'           => 'inquiries_receiver_created_index',
            'listing_images'      => 'listing_images_listing_sort_index',
        ];

        foreach ($drops as $table => $index) {
            if (Schema::hasTable($table) && $this->hasIndex($table, $index)) {
                Schema::table($table, function (Blueprint $t) use ($index) {
                    $t->dropIndex($index);
                });
            }
        }
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        $indexes = \DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
        return !empty($indexes);
    }
};
