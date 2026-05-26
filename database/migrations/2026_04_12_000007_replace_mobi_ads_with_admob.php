<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_placements') && Schema::hasColumn('ad_placements', 'provider')) {
            DB::table('ad_placements')
                ->where('provider', 'mobi')
                ->update(['provider' => 'admob']);
        }

        if (! Schema::hasTable('ad_settings')) {
            return;
        }

        $this->renameSetting('mobi_site_id', 'admob_app_id');
        $this->renameSetting('mobi_enabled', 'admob_enabled');
    }

    public function down(): void
    {
        if (Schema::hasTable('ad_placements') && Schema::hasColumn('ad_placements', 'provider')) {
            DB::table('ad_placements')
                ->where('provider', 'admob')
                ->update(['provider' => 'mobi']);
        }

        if (! Schema::hasTable('ad_settings')) {
            return;
        }

        $this->renameSetting('admob_app_id', 'mobi_site_id');
        $this->renameSetting('admob_enabled', 'mobi_enabled');
    }

    private function renameSetting(string $from, string $to): void
    {
        $existing = DB::table('ad_settings')->where('key', $from)->first();

        if (! $existing) {
            return;
        }

        $targetExists = DB::table('ad_settings')->where('key', $to)->exists();

        if (! $targetExists) {
            DB::table('ad_settings')->insert([
                'key' => $to,
                'value' => $existing->value,
                'created_at' => $existing->created_at,
                'updated_at' => $existing->updated_at,
            ]);
        }

        DB::table('ad_settings')->where('key', $from)->delete();
    }
};
