<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // Akun utama sesuai screenshot Sirama
        User::updateOrCreate(
            ['email' => '102022400041@student.test'],
            [
                'name' => 'BRIANTARA PRADHIPTA',
                'nim' => '102022400041',
                'prodi' => 'S1 Sistem Informasi',
                'kelas_mahasiswa' => 'SI-48-04',
                'dosen_wali' => 'MAZ',
                'password' => $password,
            ]
        );

        // 1.000 mahasiswa dummy untuk k6 load & stress test
        $users = [];
        for ($i = 1; $i <= 1000; $i++) {
            $nim = '1020224' . str_pad((string)$i, 5, '0', STR_PAD_LEFT);
            $users[] = [
                'name' => "Mahasiswa Test $i",
                'nim' => $nim,
                'email' => "mhs$i@student.test",
                'prodi' => 'S1 Sistem Informasi',
                'kelas_mahasiswa' => 'SI-48-04',
                'dosen_wali' => 'MAZ',
                'status_siap_registrasi' => 'SUDAH',
                'status_krs_disetujui' => 'BELUM',
                'password' => $password,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        User::insertOrIgnore($users);

        $matkuls = [
            ['kode' => 'BBK3CAB3', 'nama' => 'Komputasi Awan', 'sks' => 3, 'hari' => 'SENIN', 'mulai' => '08:30', 'selesai' => '11:30'],
            ['kode' => 'ISI413', 'nama' => 'Manajemen Data Enterprise', 'sks' => 3, 'hari' => 'SELASA', 'mulai' => '09:30', 'selesai' => '12:30'],
            ['kode' => 'SI401', 'nama' => 'Arsitektur Enterprise', 'sks' => 3, 'hari' => 'RABU', 'mulai' => '13:30', 'selesai' => '16:30'],
            ['kode' => 'SI402', 'nama' => 'Pengembangan Aplikasi Web', 'sks' => 4, 'hari' => 'KAMIS', 'mulai' => '07:30', 'selesai' => '11:30'],
            ['kode' => 'SI403', 'nama' => 'Keamanan Informasi', 'sks' => 3, 'hari' => "JUM'AT", 'mulai' => '13:30', 'selesai' => '16:30'],
            ['kode' => 'SI404', 'nama' => 'Data Warehouse & BI', 'sks' => 3, 'hari' => 'SABTU', 'mulai' => '08:30', 'selesai' => '11:30'],
        ];

        foreach ($matkuls as $m) {
            $mk = MataKuliah::updateOrCreate(
                ['kode' => $m['kode']],
                ['nama' => $m['nama'], 'sks' => $m['sks']]
            );

            // Kelas A & B (normal, kuota 40)
            Kelas::updateOrCreate(
                ['mata_kuliah_id' => $mk->id, 'nama_kelas' => 'A'],
                ['hari' => $m['hari'], 'jam_mulai' => $m['mulai'], 'jam_selesai' => $m['selesai'], 'kuota' => 40, 'terisi' => 0]
            );
            // Kelas C (target utama stress test rebutan kuota = 10)
            Kelas::updateOrCreate(
                ['mata_kuliah_id' => $mk->id, 'nama_kelas' => 'C'],
                ['hari' => $m['hari'], 'jam_mulai' => $m['mulai'], 'jam_selesai' => $m['selesai'], 'kuota' => 10, 'terisi' => 0]
            );
        }
    }
}