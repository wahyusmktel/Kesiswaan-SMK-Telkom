<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('prakerin_rapors')) {
            Schema::create('prakerin_rapors', function (Blueprint $table) {
                $table->id();
                $table->foreignId('master_siswa_id')->unique()->constrained('master_siswa')->cascadeOnDelete();
                $table->foreignId('prakerin_penempatan_id')->nullable()->constrained('prakerin_penempatans')->nullOnDelete();
                $table->string('tahun_ajaran', 30)->nullable();
                $table->string('nisn', 30)->nullable();
                $table->string('kelas', 50)->nullable();
                $table->string('program_keahlian')->nullable();
                $table->string('konsentrasi_keahlian')->nullable();
                $table->string('tempat_pkl')->nullable();
                $table->date('tanggal_mulai')->nullable();
                $table->date('tanggal_selesai')->nullable();
                $table->string('nama_instruktur')->nullable();
                $table->string('nama_pembimbing')->nullable();
                $table->json('items')->nullable();
                $table->text('catatan')->nullable();
                $table->unsignedSmallInteger('sakit')->default(0);
                $table->unsignedSmallInteger('izin')->default(0);
                $table->unsignedSmallInteger('tanpa_keterangan')->default(0);
                $table->string('wali_kelas_nama')->nullable();
                $table->string('wali_kelas_nip', 60)->nullable();
                $table->string('kota_rapor', 80)->nullable();
                $table->date('tanggal_rapor')->nullable();
                $table->string('kepala_sekolah_nama')->nullable();
                $table->string('kepala_sekolah_nip', 60)->nullable();
                $table->string('footer_right_text')->nullable();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prakerin_rapors');
    }
};
