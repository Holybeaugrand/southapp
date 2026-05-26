<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->boolean('push_enabled')->default(true);
                $table->boolean('sound_enabled')->default(true);
                $table->boolean('badge_enabled')->default(true);
                $table->boolean('preview_enabled')->default(true);
                $table->boolean('inquiry_alerts_enabled')->default(true);
                $table->boolean('listing_alerts_enabled')->default(true);
                $table->boolean('system_alerts_enabled')->default(true);
                $table->boolean('marketing_alerts_enabled')->default(false);
                $table->boolean('quiet_hours_enabled')->default(false);
                $table->string('quiet_hours_start', 5)->nullable();
                $table->string('quiet_hours_end', 5)->nullable();
                $table->timestamps();
            });

            return;
        }

        $addPreviewEnabled = ! Schema::hasColumn('notification_preferences', 'preview_enabled');
        $addInquiryAlerts = ! Schema::hasColumn('notification_preferences', 'inquiry_alerts_enabled');
        $addListingAlerts = ! Schema::hasColumn('notification_preferences', 'listing_alerts_enabled');
        $addSystemAlerts = ! Schema::hasColumn('notification_preferences', 'system_alerts_enabled');
        $addMarketingAlerts = ! Schema::hasColumn('notification_preferences', 'marketing_alerts_enabled');
        $addQuietHoursEnabled = ! Schema::hasColumn('notification_preferences', 'quiet_hours_enabled');
        $addQuietHoursStart = ! Schema::hasColumn('notification_preferences', 'quiet_hours_start');
        $addQuietHoursEnd = ! Schema::hasColumn('notification_preferences', 'quiet_hours_end');
        $addUniqueUser = ! Schema::hasIndex('notification_preferences', 'notification_preferences_user_id_unique');

        if (! ($addPreviewEnabled || $addInquiryAlerts || $addListingAlerts || $addSystemAlerts || $addMarketingAlerts || $addQuietHoursEnabled || $addQuietHoursStart || $addQuietHoursEnd || $addUniqueUser)) {
            return;
        }

        Schema::table('notification_preferences', function (Blueprint $table) use ($addPreviewEnabled, $addInquiryAlerts, $addListingAlerts, $addSystemAlerts, $addMarketingAlerts, $addQuietHoursEnabled, $addQuietHoursStart, $addQuietHoursEnd, $addUniqueUser) {
            if ($addPreviewEnabled) {
                $table->boolean('preview_enabled')->default(true)->after('badge_enabled');
            }

            if ($addInquiryAlerts) {
                $table->boolean('inquiry_alerts_enabled')->default(true)->after('preview_enabled');
            }

            if ($addListingAlerts) {
                $table->boolean('listing_alerts_enabled')->default(true)->after('inquiry_alerts_enabled');
            }

            if ($addSystemAlerts) {
                $table->boolean('system_alerts_enabled')->default(true)->after('listing_alerts_enabled');
            }

            if ($addMarketingAlerts) {
                $table->boolean('marketing_alerts_enabled')->default(false)->after('system_alerts_enabled');
            }

            if ($addQuietHoursEnabled) {
                $table->boolean('quiet_hours_enabled')->default(false)->after('marketing_alerts_enabled');
            }

            if ($addQuietHoursStart) {
                $table->string('quiet_hours_start', 5)->nullable()->after('quiet_hours_enabled');
            }

            if ($addQuietHoursEnd) {
                $table->string('quiet_hours_end', 5)->nullable()->after('quiet_hours_start');
            }

            if ($addUniqueUser) {
                $table->unique('user_id');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('notification_preferences')) {
            return;
        }

        if (
            Schema::hasColumn('notification_preferences', 'email_enabled')
            || Schema::hasColumn('notification_preferences', 'sms_enabled')
            || Schema::hasColumn('notification_preferences', 'timezone')
            || Schema::hasColumn('notification_preferences', 'quiet_hours')
        ) {
            $dropColumns = [];

            foreach ([
                'preview_enabled',
                'inquiry_alerts_enabled',
                'listing_alerts_enabled',
                'system_alerts_enabled',
                'marketing_alerts_enabled',
                'quiet_hours_enabled',
                'quiet_hours_start',
                'quiet_hours_end',
            ] as $column) {
                if (Schema::hasColumn('notification_preferences', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if ($dropColumns !== []) {
                Schema::table('notification_preferences', function (Blueprint $table) use ($dropColumns) {
                    $table->dropColumn($dropColumns);
                });
            }

            return;
        }

        Schema::dropIfExists('notification_preferences');
    }
};
