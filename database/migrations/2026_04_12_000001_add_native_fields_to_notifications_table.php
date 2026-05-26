<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $addMeta = ! Schema::hasColumn('notifications', 'meta');
        $addReadAt = ! Schema::hasColumn('notifications', 'read_at');
        $addArchivedAt = ! Schema::hasColumn('notifications', 'archived_at');
        $addDeliveredAt = ! Schema::hasColumn('notifications', 'delivered_at');
        $addReadIndex = ! Schema::hasIndex('notifications', 'notifications_user_id_is_read_index');
        $addArchivedIndex = ! Schema::hasIndex('notifications', 'notifications_user_id_archived_at_index');

        if (! ($addMeta || $addReadAt || $addArchivedAt || $addDeliveredAt || $addReadIndex || $addArchivedIndex)) {
            return;
        }

        Schema::table('notifications', function (Blueprint $table) use ($addMeta, $addReadAt, $addArchivedAt, $addDeliveredAt, $addReadIndex, $addArchivedIndex) {
            if ($addMeta) {
                $table->json('meta')->nullable()->after('action_url');
            }

            if ($addReadAt) {
                $table->timestamp('read_at')->nullable()->after('is_read');
            }

            if ($addArchivedAt) {
                $table->timestamp('archived_at')->nullable()->after('read_at');
            }

            if ($addDeliveredAt) {
                $table->timestamp('delivered_at')->nullable()->after('archived_at');
            }

            if ($addReadIndex) {
                $table->index(['user_id', 'is_read']);
            }

            if ($addArchivedIndex) {
                $table->index(['user_id', 'archived_at']);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('notifications')) {
            return;
        }

        $dropColumns = [];

        if (Schema::hasIndex('notifications', 'notifications_user_id_is_read_index')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('notifications_user_id_is_read_index');
            });
        }

        if (Schema::hasIndex('notifications', 'notifications_user_id_archived_at_index')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('notifications_user_id_archived_at_index');
            });
        }

        foreach (['meta', 'read_at', 'archived_at', 'delivered_at'] as $column) {
            if (Schema::hasColumn('notifications', $column)) {
                $dropColumns[] = $column;
            }
        }

        if ($dropColumns !== []) {
            Schema::table('notifications', function (Blueprint $table) use ($dropColumns) {
                $table->dropColumn($dropColumns);
            });
        }
    }
};
