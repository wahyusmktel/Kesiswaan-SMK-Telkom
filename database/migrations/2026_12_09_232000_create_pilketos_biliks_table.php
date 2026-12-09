<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilketos_biliks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bilik', 60);
            $table->unsignedInteger('urutan')->default(1);
            $table->string('kode_registrasi', 32)->unique();
            $table->string('device_token', 80)->nullable()->unique();
            $table->boolean('is_registered')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('registered_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->string('registered_ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilketos_biliks');
    }
};
