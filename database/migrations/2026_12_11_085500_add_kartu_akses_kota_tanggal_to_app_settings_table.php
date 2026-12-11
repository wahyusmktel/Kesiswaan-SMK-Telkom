<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('app_settings', 'kartu_akses_kota')) {
                $table->string('kartu_akses_kota', 80)
                    ->nullable()
                    ->after('principal_title');
            }
            if (!Schema::hasColumn('app_settings', 'kartu_akses_tanggal')) {
                $table->date('kartu_akses_tanggal')
                    ->nullable()
                    ->after('kartu_akses_kota');
            }
        });
    }

    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('app_settings', 'kartu_akses_kota')) {
                $cols[] = 'kartu_akses_kota';
            }
            if (Schema::hasColumn('app_settings', 'kartu_akses_tanggal')) {
                $cols[] = 'kartu_akses_tanggal';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
