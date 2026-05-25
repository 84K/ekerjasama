<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget as BaseWidget;

class KerjasamaStatusChart extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Proporsi Status Kerja Sama';

    protected function getData(): array
    {
        $statuses = [
            'aktif' => 'Aktif',
            'proses' => 'Proses / Draf',
            'berakhir' => 'Berakhir',
        ];

        $data = [];
        $labels = [];

        foreach ($statuses as $key => $label) {
            $count = Kerjasama::query()->where('status', $key)->count();
            $data[] = $count;
            $labels[] = $label;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Dokumen',
                    'data' => $data,
                    'backgroundColor' => [
                        '#10b981', // Aktif - Hijau
                        '#3b82f6', // Proses - Biru
                        '#ef4444', // Berakhir - Merah
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
