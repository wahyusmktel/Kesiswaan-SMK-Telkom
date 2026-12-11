<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_digital_signatures', function (Blueprint $table) {
            if (!Schema::hasColumn('user_digital_signatures', 'auto_sign_kartu_pelajar')) {
                $table->boolean('auto_sign_kartu_pelajar')
                    ->default(false)
                    ->after('auto_sign_surat_tugas_spmb');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_digital_signatures', function (Blueprint $table) {
            if (Schema::hasColumn('user_digital_signatures', 'auto_sign_kartu_pelajar')) {
                $table->dropColumn('auto_sign_kartu_pelajar');
            }
        });
    }
};
