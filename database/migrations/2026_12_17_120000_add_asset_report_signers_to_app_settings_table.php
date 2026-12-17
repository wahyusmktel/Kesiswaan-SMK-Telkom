<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('app_settings', 'asset_report_kaur_sarpra_user_id')) {
                $table->foreignId('asset_report_kaur_sarpra_user_id')
                    ->nullable()
                    ->after('principal_user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('app_settings', 'asset_report_principal_user_id')) {
                $table->foreignId('asset_report_principal_user_id')
                    ->nullable()
                    ->after('asset_report_kaur_sarpra_user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            foreach (['asset_report_principal_user_id', 'asset_report_kaur_sarpra_user_id'] as $col) {
                if (Schema::hasColumn('app_settings', $col)) {
                    $table->dropConstrainedForeignId($col);
                }
            }
        });
    }
};
