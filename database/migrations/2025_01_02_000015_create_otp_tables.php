<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kept as a placeholder for databases that already reference this migration.
        // The OTP and notification schema now lives in the dedicated 2026_04_12_* migrations.
    }

    public function down(): void
    {
        // Intentionally left blank. Rolling back the split migrations should be handled
        // by those dedicated migration files instead of this legacy placeholder.
    }
};
