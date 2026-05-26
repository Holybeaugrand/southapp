<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->json('service_meta')->nullable()->after('location_detail');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('is_service')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn('service_meta');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('is_service');
        });
    }
};
