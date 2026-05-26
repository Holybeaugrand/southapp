<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('push_subscriptions')) {
            Schema::create('push_subscriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('device_token', 80)->unique();
                $table->text('endpoint');
                $table->text('p256dh_key');
                $table->text('auth_key');
                $table->string('content_encoding', 20)->default('aes128gcm');
                $table->string('device_name')->nullable();
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->string('user_agent')->nullable();
                $table->unsignedBigInteger('last_notification_id')->nullable();
                $table->timestamp('last_seen_at')->nullable();
                $table->timestamp('last_sent_at')->nullable();
                $table->timestamp('last_error_at')->nullable();
                $table->text('last_error')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['user_id', 'is_active']);
                $table->index(['user_id', 'last_seen_at']);
            });

            return;
        }

        $addDeviceToken = ! Schema::hasColumn('push_subscriptions', 'device_token');
        $addP256dhKey = ! Schema::hasColumn('push_subscriptions', 'p256dh_key');
        $addAuthKey = ! Schema::hasColumn('push_subscriptions', 'auth_key');
        $addDeviceName = ! Schema::hasColumn('push_subscriptions', 'device_name');
        $addBrowser = ! Schema::hasColumn('push_subscriptions', 'browser');
        $addPlatform = ! Schema::hasColumn('push_subscriptions', 'platform');
        $addUserAgent = ! Schema::hasColumn('push_subscriptions', 'user_agent');
        $addLastNotificationId = ! Schema::hasColumn('push_subscriptions', 'last_notification_id');
        $addLastSeenAt = ! Schema::hasColumn('push_subscriptions', 'last_seen_at');
        $addLastSentAt = ! Schema::hasColumn('push_subscriptions', 'last_sent_at');
        $addLastErrorAt = ! Schema::hasColumn('push_subscriptions', 'last_error_at');
        $addLastError = ! Schema::hasColumn('push_subscriptions', 'last_error');
        $addExpiresAt = ! Schema::hasColumn('push_subscriptions', 'expires_at');
        $addIsActive = ! Schema::hasColumn('push_subscriptions', 'is_active');
        $addDeviceTokenUnique = ! Schema::hasIndex('push_subscriptions', 'push_subscriptions_device_token_unique');
        $addActiveIndex = ! Schema::hasIndex('push_subscriptions', 'push_subscriptions_user_id_is_active_index');
        $addLastSeenIndex = ! Schema::hasIndex('push_subscriptions', 'push_subscriptions_user_id_last_seen_at_index');

        if (! ($addDeviceToken || $addP256dhKey || $addAuthKey || $addDeviceName || $addBrowser || $addPlatform || $addUserAgent || $addLastNotificationId || $addLastSeenAt || $addLastSentAt || $addLastErrorAt || $addLastError || $addExpiresAt || $addIsActive || $addDeviceTokenUnique || $addActiveIndex || $addLastSeenIndex)) {
            return;
        }

        Schema::table('push_subscriptions', function (Blueprint $table) use ($addDeviceToken, $addP256dhKey, $addAuthKey, $addDeviceName, $addBrowser, $addPlatform, $addUserAgent, $addLastNotificationId, $addLastSeenAt, $addLastSentAt, $addLastErrorAt, $addLastError, $addExpiresAt, $addIsActive, $addDeviceTokenUnique, $addActiveIndex, $addLastSeenIndex) {
            if ($addDeviceToken) {
                $table->string('device_token', 80)->nullable()->after('user_id');
            }

            if ($addP256dhKey) {
                $table->text('p256dh_key')->nullable()->after('endpoint');
            }

            if ($addAuthKey) {
                $table->text('auth_key')->nullable()->after('p256dh_key');
            }

            if ($addDeviceName) {
                $table->string('device_name')->nullable()->after('content_encoding');
            }

            if ($addBrowser) {
                $table->string('browser')->nullable()->after('device_name');
            }

            if ($addPlatform) {
                $table->string('platform')->nullable()->after('browser');
            }

            if ($addUserAgent) {
                $table->string('user_agent')->nullable()->after('platform');
            }

            if ($addLastNotificationId) {
                $table->unsignedBigInteger('last_notification_id')->nullable()->after('user_agent');
            }

            if ($addLastSeenAt) {
                $table->timestamp('last_seen_at')->nullable()->after('last_notification_id');
            }

            if ($addLastSentAt) {
                $table->timestamp('last_sent_at')->nullable()->after('last_seen_at');
            }

            if ($addLastErrorAt) {
                $table->timestamp('last_error_at')->nullable()->after('last_sent_at');
            }

            if ($addLastError) {
                $table->text('last_error')->nullable()->after('last_error_at');
            }

            if ($addExpiresAt) {
                $table->timestamp('expires_at')->nullable()->after('last_error');
            }

            if ($addIsActive) {
                $table->boolean('is_active')->default(true)->after('expires_at');
            }

            if ($addDeviceTokenUnique) {
                $table->unique('device_token');
            }

            if ($addActiveIndex) {
                $table->index(['user_id', 'is_active']);
            }

            if ($addLastSeenIndex) {
                $table->index(['user_id', 'last_seen_at']);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('push_subscriptions')) {
            return;
        }

        if (
            Schema::hasColumn('push_subscriptions', 'public_key')
            || Schema::hasColumn('push_subscriptions', 'auth_token')
            || Schema::hasColumn('push_subscriptions', 'last_used_at')
        ) {
            if (Schema::hasIndex('push_subscriptions', 'push_subscriptions_device_token_unique')) {
                Schema::table('push_subscriptions', function (Blueprint $table) {
                    $table->dropUnique('push_subscriptions_device_token_unique');
                });
            }

            foreach ([
                'push_subscriptions_user_id_is_active_index',
                'push_subscriptions_user_id_last_seen_at_index',
            ] as $index) {
                if (Schema::hasIndex('push_subscriptions', $index)) {
                    Schema::table('push_subscriptions', function (Blueprint $table) use ($index) {
                        $table->dropIndex($index);
                    });
                }
            }

            $dropColumns = [];

            foreach ([
                'device_token',
                'p256dh_key',
                'auth_key',
                'device_name',
                'browser',
                'platform',
                'user_agent',
                'last_notification_id',
                'last_seen_at',
                'last_sent_at',
                'last_error_at',
                'last_error',
                'expires_at',
                'is_active',
            ] as $column) {
                if (Schema::hasColumn('push_subscriptions', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if ($dropColumns !== []) {
                Schema::table('push_subscriptions', function (Blueprint $table) use ($dropColumns) {
                    $table->dropColumn($dropColumns);
                });
            }

            return;
        }

        Schema::dropIfExists('push_subscriptions');
    }
};
