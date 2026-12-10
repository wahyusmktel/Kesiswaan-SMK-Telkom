<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilketos_periodes', function (Blueprint $table) {
            $table->boolean('online_voting_enabled')
                ->default(false)
                ->after('is_active');
            $table->string('online_access_code', 20)
                ->nullable()
                ->after('online_voting_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('pilketos_periodes', function (Blueprint $table) {
            $table->dropColumn(['online_voting_enabled', 'online_access_code']);
        });
    }
};
