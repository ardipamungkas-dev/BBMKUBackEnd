<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Riwayat;
use Illuminate\Support\Carbon;

class StatistikGrafik extends ChartWidget
{
    protected ?string $heading = 'Pengeluaran BBM dari Riwayat';
    protected string $color = 'warning';
    protected int | string | array $columnSpan = 2;

    protected function getData(): array
    {
        $year = now()->year;
        $monthlyTotals = Riwayat::query()
            ->whereYear('tanggal_upload_struk', $year)
            ->selectRaw('MONTH(tanggal_upload_struk) as month_number, SUM(harga_total) as total')
            ->groupByRaw('MONTH(tanggal_upload_struk)')
            ->pluck('total', 'month_number');

        $labels = [];
        $values = [];
        for ($month = 1; $month <= 12; $month++) {
            $labels[] = Carbon::create($year, $month, 1)->translatedFormat('F');
            $values[] = round((float) ($monthlyTotals[$month] ?? 0), 2);
        }

        return [
            'datasets' => [
                [
                    'label' => "Total Harga BBM {$year}",
                    'data' => $values,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.25)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }
    protected function getType(): string
    {
        return 'line';
    }
}
