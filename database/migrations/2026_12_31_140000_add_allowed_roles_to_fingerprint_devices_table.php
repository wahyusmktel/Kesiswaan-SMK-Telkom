<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fingerprint_devices', function (Blueprint $table) {
            if (! Schema::hasColumn('fingerprint_devices', 'allowed_roles')) {
                $table->json('allowed_roles')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('fingerprint_devices', function (Blueprint $table) {
            if (Schema::hasColumn('fingerprint_devices', 'allowed_roles')) {
                $table->dropColumn('allowed_roles');
            }
        });
    }
};
