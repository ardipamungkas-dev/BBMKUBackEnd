<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KendaraanSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        DB::table('kendaraans')->insert([
            [
                'kode_kendaraan' => 'KND-001',
                'nama_kendaraan' => 'Avanza Putih',
                'jenis_kendaraan' => 'mobil',
                'merek_kendaraan' => 'Toyota',
                'seri_model' => 'Avanza G 1.3',
                'plat_nomor' => 'B 1234 ABC',
                'nomor_rangka' => 'JT123456789012345',
                'tahun_perakitan' => '2019',
            ],
            [
                'kode_kendaraan' => 'KND-002',
                'nama_kendaraan' => 'Innova Silver',
                'jenis_kendaraan' => 'mobil',
                'merek_kendaraan' => 'Toyota',
                'seri_model' => 'Innova Reborn 2.0',
                'plat_nomor' => 'B 5678 XYZ',
                'nomor_rangka' => 'JT987654321098765',
                'tahun_perakitan' => '2020',
            ],
            [
                'kode_kendaraan' => 'KND-003',
                'nama_kendaraan' => 'Brio Merah',
                'jenis_kendaraan' => 'mobil',
                'merek_kendaraan' => 'Honda',
                'seri_model' => 'Brio Satya E',
                'plat_nomor' => 'D 1122 KLM',
                'nomor_rangka' => 'MH123456789012345',
                'tahun_perakitan' => '2021',
            ],
            [
                'kode_kendaraan' => 'KND-004',
                'nama_kendaraan' => 'Civic Hitam',
                'jenis_kendaraan' => 'mobil',
                'merek_kendaraan' => 'Honda',
                'seri_model' => 'Civic RS Turbo',
                'plat_nomor' => 'B 9988 HJK',
                'nomor_rangka' => 'MH567890123456789',
                'tahun_perakitan' => '2022',
            ],
            [
                'kode_kendaraan' => 'KND-005',
                'nama_kendaraan' => 'Yaris Kuning',
                'jenis_kendaraan' => 'mobil',
                'merek_kendaraan' => 'Toyota',
                'seri_model' => 'Yaris TRD Sportivo',
                'plat_nomor' => 'B 3344 TGH',
                'nomor_rangka' => 'JT345678901234567',
                'tahun_perakitan' => '2018',
            ],
            [
                'kode_kendaraan' => 'KND-006',
                'nama_kendaraan' => 'Vario Hitam',
                'jenis_kendaraan' => 'motor',
                'merek_kendaraan' => 'Honda',
                'seri_model' => 'Vario 150',
                'plat_nomor' => 'B 4455 UIO',
                'nomor_rangka' => 'MHV12345678909876',
                'tahun_perakitan' => '2020',
            ],
            [
                'kode_kendaraan' => 'KND-007',
                'nama_kendaraan' => 'Nmax Biru',
                'jenis_kendaraan' => 'motor',
                'merek_kendaraan' => 'Yamaha',
                'seri_model' => 'Nmax 155 Connected',
                'plat_nomor' => 'B 7788 QWE',
                'nomor_rangka' => 'JY123456789065432',
                'tahun_perakitan' => '2021',
            ],
            [
                'kode_kendaraan' => 'KND-008',
                'nama_kendaraan' => 'Beat Street',
                'jenis_kendaraan' => 'motor',
                'merek_kendaraan' => 'Honda',
                'seri_model' => 'Beat Street eSP',
                'plat_nomor' => 'F 2211 ASD',
                'nomor_rangka' => 'MHV67890123456789',
                'tahun_perakitan' => '2019',
            ],
            [
                'kode_kendaraan' => 'KND-009',
                'nama_kendaraan' => 'Scoopy Cream',
                'jenis_kendaraan' => 'motor',
                'merek_kendaraan' => 'Honda',
                'seri_model' => 'Scoopy Prestige',
                'plat_nomor' => 'B 9090 POI',
                'nomor_rangka' => 'MHV98765432109876',
                'tahun_perakitan' => '2022',
            ],
            [
                'kode_kendaraan' => 'KND-010',
                'nama_kendaraan' => 'Vespa Hijau',
                'jenis_kendaraan' => 'motor',
                'merek_kendaraan' => 'Piaggio',
                'seri_model' => 'Vespa Primavera 150',
                'plat_nomor' => 'B 5678 MNO',
                'nomor_rangka' => 'PIA12345678904321',
                'tahun_perakitan' => '2023',
            ],
        ]);
    }
}