<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->nullable()->unique()->after('name');
            $table->string('prodi')->default('S1 Sistem Informasi')->after('nim');
            $table->string('kelas_mahasiswa')->default('SI-48-04')->after('prodi');
            $table->string('dosen_wali')->default('MAZ')->after('kelas_mahasiswa');
            $table->string('status_siap_registrasi')->default('SUDAH')->after('dosen_wali');
            $table->string('status_krs_disetujui')->default('BELUM')->after('status_siap_registrasi');
        });

        Schema::create('mata_kuliahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->unsignedTinyInteger('sks');
            $table->timestamps();
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->cascadeOnDelete();
            $table->string('nama_kelas'); // contoh: SI-48-04, C (rebutan)
            $table->string('hari');       // SENIN..MINGGU
            $table->string('jam_mulai');  // 08:30
            $table->string('jam_selesai'); // 10:30
            $table->unsignedInteger('kuota');
            $table->unsignedInteger('terisi')->default(0);
            $table->timestamps();
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('semester')->default('SEMESTER GENAP - 2627');
            $table->string('status')->default('BERLAKU'); // BERLAKU / BATAL
            $table->timestamps();

            $table->unique(['user_id', 'kelas_id']);
        });

        Schema::create('log_proses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kategori'); // MATA_KULIAH | REGISTRASI
            $table->string('proses');   // AMBIL KELAS | BATAL KELAS | LOGIN
            $table->string('jenis')->nullable(); // TAMBAH | HAPUS
            $table->string('mata_kuliah')->nullable();
            $table->string('pengguna');
            $table->string('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_proses');
        Schema::dropIfExists('krs');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('mata_kuliahs');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nim', 'prodi', 'kelas_mahasiswa', 'dosen_wali',
                'status_siap_registrasi', 'status_krs_disetujui'
            ]);
        });
    }
};