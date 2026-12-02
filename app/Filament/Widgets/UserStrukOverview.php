<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Riwayat; // Pastikan nama model sesuai dengan tabel struk Anda
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStrukOverview extends BaseWidget
{
    // Di dalam file UserStrukOverview.php
protected int | string | array $columnSpan = "full";
    protected function getStats(): array
    {
        return [
            // Statistik Data Struk
            Stat::make('Data Struk', Riwayat::count())
                ->description('Total riwayat struk yang terinput')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('success'),

            Stat::make('Total Pengeluaran BBM', 'Rp ' . number_format((float) Riwayat::sum('harga_total'), 0, ',', '.'))
                ->description('Akumulasi harga dari seluruh riwayat')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            // Statistik Data Pengguna
            Stat::make('Data Pengguna', User::count())
                ->description('Total pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
        ];
    }
}