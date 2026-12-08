<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * NIM tim pengembang: akun ini login lewat Google SSO, jadi password-nya NULL.
     */
    public const TEAM_NIMS = ['2510512027', '2510512072', '2510512082', '2510512121', '2510512122', '2510512119'];

    /**
     * Seed 40 UPNVJ FIK accounts.
     *
     * - 6 akun tim pengembang: login lewat Google SSO (password NULL).
     * - 34 akun demo (dosen & mahasiswa): bisa login lewat form email + kata sandi
     *   dengan kata sandi demo (default "password", bisa diganti lewat SEED_DEMO_PASSWORD di .env),
     *   supaya aplikasi tetap bisa didemokan tanpa kredensial Google.
     */
    public function run(): void
    {
        // Hash dihitung sekali saja supaya seeding 34 akun tetap cepat.
        $demoPasswordHash = Hash::make((string) env('SEED_DEMO_PASSWORD', 'password'));

        $users = [
            // 6 Tim Pengembang (Mahasiswa Sistem Informasi)
            [
                'name' => 'Kenny Tana Haholongan Pandia',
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

            // Dosen FIK (6 akun)
            [
                'name' => 'Dr. Eko Prasetyo, M.Kom.',
                'nim' => null,
                'email' => 'eko.prasetyo@dosen.upnvj.ac.id',
                'role' => 'lecturer',
                'program_studi' => 'Fakultas Ilmu Komputer',
            ],
            [
                'name' => 'Sari Wulandari, S.Kom., M.T.',
                'nim' => null,
                'email' => 'sari.wulandari@dosen.upnvj.ac.id',
                'role' => 'lecturer',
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
            $isTeam = in_array($data['nim'] ?? null, self::TEAM_NIMS, true);

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $data['name'],
                    'nim' => $data['nim'] ?? null,
                    'program_studi' => $data['program_studi'] ?? 'Sistem Informasi',
                    'email_verified_at' => now(),
                    'password' => $isTeam ? null : $demoPasswordHash,
                ]
            );

            $user->forceFill([
                'role' => $data['role'] ?? 'student',
            ])->save();
        }
    }
}
