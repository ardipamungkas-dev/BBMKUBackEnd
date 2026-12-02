<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OperasionalSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        $operasionals = [
            [
                'user_id' => 3,
                'kendaraan_id' => 1,
                'foto_kendaraan' => 'uploads/kendaraan/mobil1.jpg',
                'foto_stnk' => 'uploads/stnk/stnk1.jpg',
                'tanggal_operasional' => '2025-10-01',
                'tujuan' => 'Pengantaran barang ke gudang cabang Bekasi',
                'jarak_tempuh' => 42,
            ],
            [
                'user_id' => 4,
                'kendaraan_id' => 2,
                'foto_kendaraan' => 'uploads/kendaraan/motor1.jpg',
                'foto_stnk' => 'uploads/stnk/stnk2.jpg',
                'tanggal_operasional' => '2025-10-02',
                'tujuan' => 'Distribusi dokumen ke kantor pusat Jakarta',
                'jarak_tempuh' => 15,
            ],
            [
                'user_id' => 5,
                'kendaraan_id' => 3,
                'foto_kendaraan' => 'uploads/kendaraan/mobil2.jpg',
                'foto_stnk' => 'uploads/stnk/stnk3.jpg',
                'tanggal_operasional' => '2025-10-03',
                'tujuan' => 'Pengiriman sparepart ke pelanggan Tangerang',
                'jarak_tempuh' => 58,
            ],
            [
                'user_id' => 6,
                'kendaraan_id' => 4,
                'foto_kendaraan' => 'uploads/kendaraan/motor2.jpg',
                'foto_stnk' => 'uploads/stnk/stnk4.jpg',
                'tanggal_operasional' => '2025-10-04',
                'tujuan' => 'Pengecekan alat di area proyek Bogor',
                'jarak_tempuh' => 23,
            ],
            [
                'user_id' => 7,
                'kendaraan_id' => 5,
                'foto_kendaraan' => 'uploads/kendaraan/mobil3.jpg',
                'foto_stnk' => 'uploads/stnk/stnk5.jpg',
                'tanggal_operasional' => '2025-10-05',
                'tujuan' => 'Pengiriman bahan bakar ke stasiun pengisian cabang Bandung',
                'jarak_tempuh' => 110,
            ],
            [
                'user_id' => 8,
                'kendaraan_id' => 6,
                'foto_kendaraan' => 'uploads/kendaraan/motor3.jpg',
                'foto_stnk' => 'uploads/stnk/stnk6.jpg',
                'tanggal_operasional' => '2025-10-06',
                'tujuan' => 'Pengiriman dokumen pelanggan di Surabaya',
                'jarak_tempuh' => 12,
            ],
            [
                'user_id' => 9,
                'kendaraan_id' => 7,
                'foto_kendaraan' => 'uploads/kendaraan/mobil4.jpg',
                'foto_stnk' => 'uploads/stnk/stnk7.jpg',
                'tanggal_operasional' => '2025-10-07',
                'tujuan' => 'Pengecekan armada ke bengkel resmi',
                'jarak_tempuh' => 9,
            ],
            [
                'user_id' => 10,
                'kendaraan_id' => 8,
                'foto_kendaraan' => 'uploads/kendaraan/motor4.jpg',
                'foto_stnk' => 'uploads/stnk/stnk8.jpg',
                'tanggal_operasional' => '2025-10-08',
                'tujuan' => 'Antar pesanan pelanggan di Denpasar',
                'jarak_tempuh' => 18,
            ],
            [
                'user_id' => 3,
                'kendaraan_id' => 9,
                'foto_kendaraan' => 'uploads/kendaraan/mobil5.jpg',
                'foto_stnk' => 'uploads/stnk/stnk9.jpg',
                'tanggal_operasional' => '2025-10-09',
                'tujuan' => 'Kunjungan ke gudang utama Semarang',
                'jarak_tempuh' => 65,
            ],
            [
                'user_id' => 4,
                'kendaraan_id' => 10,
                'foto_kendaraan' => 'uploads/kendaraan/motor5.jpg',
                'foto_stnk' => 'uploads/stnk/stnk10.jpg',
                'tanggal_operasional' => '2025-10-10',
                'tujuan' => 'Antar laporan ke kantor cabang Yogyakarta',
                'jarak_tempuh' => 27,
            ],
        ];

        DB::table('operasionals')->insert($operasionals);
    }
}
