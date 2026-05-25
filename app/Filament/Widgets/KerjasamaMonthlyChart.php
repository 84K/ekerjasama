<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget as BaseWidget;

class KerjasamaMonthlyChart extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Tren Pembentukan Kerja Sama Baru (Tahun Ini)';

    protected static string $color = 'info';

    protected function getData(): array
    {
        $year = Carbon::now()->year;

        $mouData = [];
        $moaData = [];

        for ($month = 1; $month <= 12; $month++) {
            $mouCount = Kerjasama::query()
                ->where('tipe', 'MoU')
                ->whereYear('tanggal_mulai', $year)
                ->whereMonth('tanggal_mulai', $month)
                ->count();

            $moaCount = Kerjasama::query()
                ->where('tipe', 'MoA')
                ->whereYear('tanggal_mulai', $year)
                ->whereMonth('tanggal_mulai', $month)
                ->count();

            $mouData[] = $mouCount;
            $moaData[] = $moaCount;
        }

        return [
            'datasets' => [
                [
                    'label' => 'MoU (Nota Kesepahaman)',
                    'data' => $mouData,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.3,
                ],
                [
                    'label' => 'MoA (Perjanjian Kerja Sama)',
                    'data' => $moaData,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.3,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
