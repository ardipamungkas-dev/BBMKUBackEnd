<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Filament\Widgets\UserStrukOverview; // Import widget Anda
use Filament\Widgets\AccountWidget; // Import widget Welcome bawaan

class Dashboard extends Page
{
    protected string $view = 'filament.pages.dashboard';

    // 1. Mengatur agar area widget di header dibagi menjadi 2 kolom
    public function getHeaderWidgetsColumns(): int | array
    {
        return 1;
    }

    // 2. Mendaftarkan widget yang ingin ditampilkan di bagian atas
    protected function getHeaderWidgets(): array
    {
        return [
            AccountWidget::class, // Kotak Welcome (Kiri)
            UserStrukOverview::class, // Kotak Statistik Anda (Kanan)
        ];
    }
}