<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ad_placements', function (Blueprint $table) {
            $table->string('provider')->default('adsense')->after('name')->comment('adsense or admob');
            $table->text('custom_code')->nullable()->after('slot_id')->comment('Custom embed code for Google AdMob or custom placements');
        });
    }

    public function down(): void
    {
        Schema::table('ad_placements', function (Blueprint $table) {
            $table->dropColumn(['provider', 'custom_code']);
        });
    }
};
