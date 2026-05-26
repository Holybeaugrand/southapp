<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('otp_challenges')) {
            Schema::create('otp_challenges', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('purpose')->index();
                $table->string('channel', 20);
                $table->text('destination')->nullable();
                $table->string('code_hash');
                $table->unsignedTinyInteger('code_length')->default(6);
                $table->unsignedSmallInteger('attempts')->default(0);
                $table->unsignedSmallInteger('max_attempts')->default(5);
                $table->unsignedSmallInteger('resend_count')->default(0);
                $table->unsignedSmallInteger('max_resends')->default(5);
                $table->timestamp('expires_at');
                $table->timestamp('resend_available_at')->nullable();
                $table->timestamp('locked_until')->nullable();
                $table->timestamp('verified_at')->nullable();
                $table->timestamp('consumed_at')->nullable();
                $table->timestamp('last_sent_at')->nullable();
                $table->string('delivery_status')->default('pending');
                $table->text('last_delivery_error')->nullable();
                $table->json('metadata')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->string('verified_ip_address', 45)->nullable();
                $table->text('verified_user_agent')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'purpose']);
                $table->index(['purpose', 'channel']);
                $table->index(['delivery_status', 'expires_at']);
            });

            return;
        }

        $addLockedUntil = ! Schema::hasColumn('otp_challenges', 'locked_until');
        $addVerifiedAt = ! Schema::hasColumn('otp_challenges', 'verified_at');
        $addConsumedAt = ! Schema::hasColumn('otp_challenges', 'consumed_at');
        $addLastSentAt = ! Schema::hasColumn('otp_challenges', 'last_sent_at');
        $addLastDeliveryError = ! Schema::hasColumn('otp_challenges', 'last_delivery_error');
        $addVerifiedIpAddress = ! Schema::hasColumn('otp_challenges', 'verified_ip_address');
        $addVerifiedUserAgent = ! Schema::hasColumn('otp_challenges', 'verified_user_agent');
        $addUserPurposeIndex = ! Schema::hasIndex('otp_challenges', 'otp_challenges_user_id_purpose_index');
        $addPurposeChannelIndex = ! Schema::hasIndex('otp_challenges', 'otp_challenges_purpose_channel_index');
        $addDeliveryExpiryIndex = ! Schema::hasIndex('otp_challenges', 'otp_challenges_delivery_status_expires_at_index');

        if (! ($addLockedUntil || $addVerifiedAt || $addConsumedAt || $addLastSentAt || $addLastDeliveryError || $addVerifiedIpAddress || $addVerifiedUserAgent || $addUserPurposeIndex || $addPurposeChannelIndex || $addDeliveryExpiryIndex)) {
            return;
        }

        Schema::table('otp_challenges', function (Blueprint $table) use ($addLockedUntil, $addVerifiedAt, $addConsumedAt, $addLastSentAt, $addLastDeliveryError, $addVerifiedIpAddress, $addVerifiedUserAgent, $addUserPurposeIndex, $addPurposeChannelIndex, $addDeliveryExpiryIndex) {
            if ($addLockedUntil) {
                $table->timestamp('locked_until')->nullable()->after('resend_available_at');
            }

            if ($addVerifiedAt) {
                $table->timestamp('verified_at')->nullable()->after('locked_until');
            }

            if ($addConsumedAt) {
                $table->timestamp('consumed_at')->nullable()->after('verified_at');
            }

            if ($addLastSentAt) {
                $table->timestamp('last_sent_at')->nullable()->after('consumed_at');
            }

            if ($addLastDeliveryError) {
                $table->text('last_delivery_error')->nullable()->after('delivery_status');
            }

            if ($addVerifiedIpAddress) {
                $table->string('verified_ip_address', 45)->nullable()->after('user_agent');
            }

            if ($addVerifiedUserAgent) {
                $table->text('verified_user_agent')->nullable()->after('verified_ip_address');
            }

            if ($addUserPurposeIndex) {
                $table->index(['user_id', 'purpose']);
            }

            if ($addPurposeChannelIndex) {
                $table->index(['purpose', 'channel']);
            }

            if ($addDeliveryExpiryIndex) {
                $table->index(['delivery_status', 'expires_at']);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('otp_challenges')) {
            return;
        }

        if (
            Schema::hasIndex('otp_challenges', 'otp_challenges_user_id_purpose_expires_at_index')
            || Schema::hasIndex('otp_challenges', 'otp_challenges_expires_at_index')
        ) {
            foreach ([
                'otp_challenges_user_id_purpose_index',
                'otp_challenges_purpose_channel_index',
                'otp_challenges_delivery_status_expires_at_index',
            ] as $index) {
                if (Schema::hasIndex('otp_challenges', $index)) {
                    Schema::table('otp_challenges', function (Blueprint $table) use ($index) {
                        $table->dropIndex($index);
                    });
                }
            }

            $dropColumns = [];

            foreach ([
                'locked_until',
                'verified_at',
                'consumed_at',
                'last_sent_at',
                'last_delivery_error',
                'verified_ip_address',
                'verified_user_agent',
            ] as $column) {
                if (Schema::hasColumn('otp_challenges', $column)) {
                    $dropColumns[] = $column;
                }
            }

            if ($dropColumns !== []) {
                Schema::table('otp_challenges', function (Blueprint $table) use ($dropColumns) {
                    $table->dropColumn($dropColumns);
                });
            }

            return;
        }

        Schema::dropIfExists('otp_challenges');
    }
};
