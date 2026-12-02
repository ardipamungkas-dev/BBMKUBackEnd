<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            // ==== ADMIN ====
            [
                'name' => 'Admin Utama',
                'email' => 'admin1@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'nomor_hp' => '081234567890',
                'jenis_kelamin' => 'laki-laki',
                'foto' => 'uploads/user/user0.jpg',
            ],
            [
                'name' => 'Admin Kedua',
                'email' => 'admin2@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'alamat' => 'Jl. Sudirman No. 5, Bandung',
                'nomor_hp' => '082345678901',
                'jenis_kelamin' => 'perempuan',
                'foto' => 'uploads/user/user1.jpg',
            ],

            // ==== DELIVERYMAN ====
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Melati No. 2, Surabaya',
                'nomor_hp' => '081223344556',
                'jenis_kelamin' => 'laki-laki',
                'foto' => 'uploads/user/user2.jpg',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Kenanga No. 3, Yogyakarta',
                'nomor_hp' => '081334455667',
                'jenis_kelamin' => 'perempuan',
                'foto' => 'uploads/user/user3.jpg',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Diponegoro No. 4, Medan',
                'nomor_hp' => '081445566778',
                'jenis_kelamin' => 'laki-laki',
                'foto' => 'uploads/user/user4.jpg',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Pahlawan No. 8, Semarang',
                'nomor_hp' => '081556677889',
                'jenis_kelamin' => 'perempuan',
                'foto' => 'uploads/user/user5.jpg',
            ],
            [
                'name' => 'Rudi Hartono',
                'email' => 'rudi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Mawar No. 12, Bogor',
                'nomor_hp' => '081667788990',
                'jenis_kelamin' => 'laki-laki',
                'foto' => 'uploads/user/user6.jpg',
            ],
            [
                'name' => 'Lina Marlina',
                'email' => 'lina@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Anggrek No. 1, Malang',
                'nomor_hp' => '081778899001',
                'jenis_kelamin' => 'perempuan',
                'foto' => 'uploads/user/user7.jpg',
            ],
            [
                'name' => 'Eko Wibowo',
                'email' => 'eko@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'inactive',
                'alamat' => 'Jl. Melur No. 9, Palembang',
                'nomor_hp' => '081889900112',
                'jenis_kelamin' => 'laki-laki',
                'foto' => 'uploads/user/user8.jpg',
            ],
            [
                'name' => 'Rina Kusuma',
                'email' => 'rina@example.com',
                'password' => Hash::make('password123'),
                'role' => 'deliveryman',
                'status' => 'active',
                'alamat' => 'Jl. Dahlia No. 7, Denpasar',
                'nomor_hp' => '081990011223',
                'jenis_kelamin' => 'perempuan',
                'foto' => 'uploads/user/user9.jpg',
            ],
        ]);
    }
}
