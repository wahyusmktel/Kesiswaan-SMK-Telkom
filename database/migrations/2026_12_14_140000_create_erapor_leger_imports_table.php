<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('erapor_leger_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_pelajaran_id')->nullable()->constrained('tahun_pelajaran')->nullOnDelete();
            $table->foreignId('rombel_id')->nullable()->constrained('rombels')->nullOnDelete();
            $table->string('school_year', 30); // Contoh: 2025/2026
            $table->string('semester', 20);    // Ganjil / Genap
            $table->string('class_name', 100); // Contoh: X ANIMASI
            $table->string('school_name', 180)->nullable();
            $table->json('subject_columns')->nullable();
            $table->json('ekskul_columns')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('matched_rows')->default(0);
            $table->unsignedInteger('unmatched_rows')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_year', 'semester', 'class_name'], 'erapor_leger_batch_period_idx');
        });

        Schema::create('erapor_leger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('erapor_leger_batch_id')->constrained('erapor_leger_batches')->cascadeOnDelete();
            $table->foreignId('master_siswa_id')->nullable()->constrained('master_siswa')->nullOnDelete();
            $table->unsignedInteger('row_number')->default(0);
            $table->string('student_name');
            $table->string('nisn', 30)->nullable();
            $table->string('nis', 50)->nullable();
            $table->json('grades')->nullable();
            $table->decimal('total_score', 8, 2)->nullable();
            $table->decimal('average_score', 6, 2)->nullable();
            $table->unsignedInteger('class_rank')->nullable();
            $table->unsignedSmallInteger('sick_days')->default(0);
            $table->unsignedSmallInteger('permitted_days')->default(0);
            $table->unsignedSmallInteger('absent_days')->default(0);
            $table->json('extracurriculars')->nullable();
            $table->timestamps();

            $table->index(['master_siswa_id', 'erapor_leger_batch_id'], 'erapor_leger_entry_student_idx');
            $table->index('nisn');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('erapor_leger_entries');
        Schema::dropIfExists('erapor_leger_batches');
    }
};
