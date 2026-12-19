<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('app_settings', 'google_workspace_enabled')) {
                $table->boolean('google_workspace_enabled')->default(false)->after('stella_ai_enabled');
            }
            if (! Schema::hasColumn('app_settings', 'google_workspace_domain')) {
                $table->string('google_workspace_domain')->nullable()->after('google_workspace_enabled');
            }
            if (! Schema::hasColumn('app_settings', 'google_workspace_admin_email')) {
                $table->string('google_workspace_admin_email')->nullable()->after('google_workspace_domain');
            }
            if (! Schema::hasColumn('app_settings', 'google_workspace_service_account_json')) {
                $table->longText('google_workspace_service_account_json')->nullable()->after('google_workspace_admin_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('app_settings', 'google_workspace_enabled') ? 'google_workspace_enabled' : null,
                Schema::hasColumn('app_settings', 'google_workspace_domain') ? 'google_workspace_domain' : null,
                Schema::hasColumn('app_settings', 'google_workspace_admin_email') ? 'google_workspace_admin_email' : null,
                Schema::hasColumn('app_settings', 'google_workspace_service_account_json') ? 'google_workspace_service_account_json' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
