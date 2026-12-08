<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed 40 UPNVJ FIK accounts (Google SSO login, no password required).
     */
    public function run(): void
    {
        $users = [
            // 6 Tim Pengembang (Mahasiswa Sistem Informasi)
            [
                'name' => 'Kenny Tanna Haholongan Pandia',
                'nim' => '2510512027',
                'email' => '2510512027@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Muhammad Naufal Ghani',
                'nim' => '2510512072',
                'email' => '2510512072@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Firyal Humaira Asyaffa',
                'nim' => '2510512082',
                'email' => '2510512082@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Kenzia Zahwa Eddyputri',
                'nim' => '2510512121',
                'email' => '2510512121@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Tracy Gabriella Donda Sitorus',
                'nim' => '2510512122',
                'email' => '2510512122@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Vrista Darin Nadira',
                'nim' => '2510512119',
                'email' => '2510512119@mahasiswa.upnvj.ac.id',
                'role' => 'student',
                'program_studi' => 'Sistem Informasi',
            ],

            // Admin, Petugas PJ, dan Dosen FIK (6 akun)
            [
                'name' => 'Admin PJ FIK UPNVJ',
                'nim' => null,
                'email' => 'admin@dosen.upnvj.ac.id',
                'role' => 'admin',
                'program_studi' => 'Fakultas Ilmu Komputer',
            ],
            [
                'name' => 'Petugas PJ Gedung Ki Hadjar',
                'nim' => null,
                'email' => 'pj.fik@dosen.upnvj.ac.id',
                'role' => 'pj',
                'program_studi' => 'Fakultas Ilmu Komputer',
            ],
            [
                'name' => 'Dosen FIK UPNVJ',
                'nim' => null,
                'email' => 'dosen@dosen.upnvj.ac.id',
                'role' => 'lecturer',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Dr. Andi Wijaya, M.Kom.',
                'nim' => null,
                'email' => 'andi.wijaya@dosen.upnvj.ac.id',
                'role' => 'lecturer',
                'program_studi' => 'Informatika',
            ],
            [
                'name' => 'Rina Kartika, S.Kom., M.T.I.',
                'nim' => null,
                'email' => 'rina.kartika@dosen.upnvj.ac.id',
                'role' => 'lecturer',
                'program_studi' => 'Sistem Informasi',
            ],
            [
                'name' => 'Budi Hartono, M.Cs.',
                'nim' => null,
                'email' => 'budi.hartono@dosen.upnvj.ac.id',
                'role' => 'lecturer',
                'program_studi' => 'Sains Data',
            ],

            // 28 Mahasiswa FIK UPNVJ (total 40 akun)
            ['name' => 'Aulia Rahmawati', 'nim' => '2510512001', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Rafi Pratama Putra', 'nim' => '2510512002', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Nadia Salsabila', 'nim' => '2510512003', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Dimas Aditya Nugroho', 'nim' => '2510512004', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Siti Nurhaliza Putri', 'nim' => '2510512005', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Fajar Ramadhan', 'nim' => '2510512006', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Intan Permata Sari', 'nim' => '2510512007', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Bagas Mahendra', 'nim' => '2510512008', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Zahra Khairunnisa', 'nim' => '2510512009', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Reza Fauzan Hakim', 'nim' => '2510512010', 'program_studi' => 'Sistem Informasi'],
            ['name' => 'Dewi Anggraini', 'nim' => '2510511011', 'program_studi' => 'Informatika'],
            ['name' => 'Ilham Saputra', 'nim' => '2510511012', 'program_studi' => 'Informatika'],
            ['name' => 'Putri Amelia Kusuma', 'nim' => '2510511013', 'program_studi' => 'Informatika'],
            ['name' => 'Kevin Jonathan', 'nim' => '2510511014', 'program_studi' => 'Informatika'],
            ['name' => 'Larasati Wulandari', 'nim' => '2510511015', 'program_studi' => 'Informatika'],
            ['name' => 'Farhan Alfarizi', 'nim' => '2510511016', 'program_studi' => 'Informatika'],
            ['name' => 'Clara Nathania', 'nim' => '2510511017', 'program_studi' => 'Informatika'],
            ['name' => 'Yusuf Ibrahim', 'nim' => '2510511018', 'program_studi' => 'Informatika'],
            ['name' => 'Anisa Fitriani', 'nim' => '2510511019', 'program_studi' => 'Informatika'],
            ['name' => 'Rizky Hidayatullah', 'nim' => '2510511020', 'program_studi' => 'Informatika'],
            ['name' => 'Tiara Puspita Dewi', 'nim' => '2510514021', 'program_studi' => 'Sains Data'],
            ['name' => 'Galih Prakoso', 'nim' => '2510514022', 'program_studi' => 'Sains Data'],
            ['name' => 'Mutiara Azzahra', 'nim' => '2510514023', 'program_studi' => 'Sains Data'],
            ['name' => 'Alvin Kurniawan', 'nim' => '2510514024', 'program_studi' => 'Sains Data'],
            ['name' => 'Shinta Maharani', 'nim' => '2510510025', 'program_studi' => 'D3 Sistem Informasi'],
            ['name' => 'Bima Sakti Wibowo', 'nim' => '2510510026', 'program_studi' => 'D3 Sistem Informasi'],
            ['name' => 'Hana Oktaviani', 'nim' => '2510510028', 'program_studi' => 'D3 Sistem Informasi'],
            ['name' => 'Daffa Arya Pratama', 'nim' => '2510510029', 'program_studi' => 'D3 Sistem Informasi'],
        ];

        foreach ($users as $data) {
            $email = $data['email'] ?? ($data['nim'] . '@mahasiswa.upnvj.ac.id');

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $data['name'],
                    'nim' => $data['nim'] ?? null,
                    'program_studi' => $data['program_studi'] ?? 'Sistem Informasi',
                    'email_verified_at' => now(),
                    'password' => null,
                ]
            );

            $user->forceFill([
                'role' => $data['role'] ?? 'student',
            ])->save();
        }
    }
}
