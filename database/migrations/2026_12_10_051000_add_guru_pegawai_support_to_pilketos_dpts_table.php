<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilketos_dpts', function (Blueprint $table) {
            $table->foreignId('master_guru_id')
                ->nullable()
                ->after('master_siswa_id')
                ->constrained('master_gurus')
                ->nullOnDelete();
            $table->string('tipe_pemilih', 20)
                ->default('siswa')
                ->after('master_guru_id')
                ->index();
        });
    }

    public function down(): void
    {
        Schema::table('pilketos_dpts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('master_guru_id');
            $table->dropColumn('tipe_pemilih');
        });
    }
};
