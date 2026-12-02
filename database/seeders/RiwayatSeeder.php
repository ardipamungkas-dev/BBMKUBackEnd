<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiwayatSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        $riwayats = [
            [
                'file_struk' => 'uploads/struk/struk1.jpg',
                'jenis_bbm' => 'pertalite',
                'jumlah_liter' => 20,
                'harga_perliter' => 10000.00,
                'harga_total' => 200000.00,
                'tanggal_upload_struk' => '2025-10-01 08:15:00',
                'operasional_id' => 1,
            ],
            [
                'file_struk' => 'uploads/struk/struk2.jpg',
                'jenis_bbm' => 'pertamax',
                'jumlah_liter' => 35,
                'harga_perliter' => 13500.00,
                'harga_total' => 472500.00,
                'tanggal_upload_struk' => '2025-10-02 09:30:00',
                'operasional_id' => 2,
            ],
            [
                'file_struk' => 'uploads/struk/struk3.jpg',
                'jenis_bbm' => 'premium',
                'jumlah_liter' => 15,
                'harga_perliter' => 8500.00,
                'harga_total' => 127500.00,
                'tanggal_upload_struk' => '2025-10-03 10:10:00',
                'operasional_id' => 3,
            ],
            [
                'file_struk' => 'uploads/struk/struk4.jpg',
                'jenis_bbm' => 'pertalite',
                'jumlah_liter' => 25,
                'harga_perliter' => 10000.00,
                'harga_total' => 250000.00,
                'tanggal_upload_struk' => '2025-10-04 11:25:00',
                'operasional_id' => 4,
            ],
            [
                'file_struk' => 'uploads/struk/struk5.jpg',
                'jenis_bbm' => 'pertamax',
                'jumlah_liter' => 30,
                'harga_perliter' => 13500.00,
                'harga_total' => 405000.00,
                'tanggal_upload_struk' => '2025-10-05 12:00:00',
                'operasional_id' => 5,
            ],
            [
                'file_struk' => 'uploads/struk/struk6.jpg',
                'jenis_bbm' => 'pertalite',
                'jumlah_liter' => 10,
                'harga_perliter' => 10000.00,
                'harga_total' => 100000.00,
                'tanggal_upload_struk' => '2025-10-06 13:10:00',
                'operasional_id' => 6,
            ],
            [
                'file_struk' => 'uploads/struk/struk7.jpg',
                'jenis_bbm' => 'premium',
                'jumlah_liter' => 12,
                'harga_perliter' => 8500.00,
                'harga_total' => 102000.00,
                'tanggal_upload_struk' => '2025-10-07 14:20:00',
                'operasional_id' => 7,
            ],
            [
                'file_struk' => 'uploads/struk/struk8.jpg',
                'jenis_bbm' => 'pertamax',
                'jumlah_liter' => 40,
                'harga_perliter' => 13500.00,
                'harga_total' => 540000.00,
                'tanggal_upload_struk' => '2025-10-08 15:00:00',
                'operasional_id' => 8,
            ],
            [
                'file_struk' => 'uploads/struk/struk9.jpg',
                'jenis_bbm' => 'pertalite',
                'jumlah_liter' => 22,
                'harga_perliter' => 10000.00,
                'harga_total' => 220000.00,
                'tanggal_upload_struk' => '2025-10-09 16:45:00',
                'operasional_id' => 9,
            ],
            [
                'file_struk' => 'uploads/struk/struk10.jpg',
                'jenis_bbm' => 'premium',
                'jumlah_liter' => 18,
                'harga_perliter' => 8500.00,
                'harga_total' => 153000.00,
                'tanggal_upload_struk' => '2025-10-10 17:30:00',
                'operasional_id' => 10,
            ],
        ];

        DB::table('riwayats')->insert($riwayats);
    }
}