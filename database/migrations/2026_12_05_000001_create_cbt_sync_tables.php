<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cbt_sync_settings', function (Blueprint $table) {
            $table->id();
            $table->string('server_host')->nullable();
            $table->text('api_key')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->foreignId('last_synced_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('last_sync_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('cbt_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('moodle_category_id')->unique();
            $table->string('name');
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('cbt_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_category_id')->constrained('cbt_categories')->cascadeOnDelete();
            $table->unsignedBigInteger('moodle_quiz_id')->unique();
            $table->unsignedBigInteger('moodle_course_id')->index();
            $table->string('shortname');
            $table->string('fullname');
            $table->decimal('max_grade', 8, 2)->default(100);
            $table->decimal('sumgrades', 8, 2)->default(0);
            $table->unsignedInteger('timelimit')->default(0);
            $table->timestamp('timeopen')->nullable();
            $table->unsignedInteger('question_count')->default(0);
            $table->unsignedInteger('enrolled_count')->default(0);
            $table->unsignedInteger('finished_count')->default(0);
            $table->longText('questions_json')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->foreignId('last_synced_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('cbt_quiz_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_quiz_id')->constrained('cbt_quizzes')->cascadeOnDelete();
            $table->unsignedBigInteger('moodle_user_id');
            $table->string('username')->index();
            $table->string('nama_lengkap');
            $table->string('rombel')->index();
            $table->string('ruang')->nullable();
            $table->string('status', 40)->default('Belum Ujian');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->decimal('duration_minutes', 6, 1)->nullable();
            $table->decimal('raw_score', 8, 2)->nullable();
            $table->decimal('final_score', 8, 2)->nullable();
            $table->json('answers_letters')->nullable();
            $table->json('answers_scores')->nullable();
            $table->timestamps();

            $table->unique(['cbt_quiz_id', 'moodle_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbt_quiz_results');
        Schema::dropIfExists('cbt_quizzes');
        Schema::dropIfExists('cbt_categories');
        Schema::dropIfExists('cbt_sync_settings');
    }
};
