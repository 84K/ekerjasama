<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget as BaseWidget;

class MitraCategoryChart extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Sebaran Berdasarkan Kategori Mitra';

    protected function getData(): array
    {
        $categories = [
            'pemerintah' => 'Pemerintah',
            'swasta' => 'Swasta / Industri',
            'universitas' => 'Perguruan Tinggi',
            'lainnya' => 'Lainnya',
        ];

        $data = [];
        $labels = [];

        foreach ($categories as $key => $label) {
            $count = Kerjasama::query()->where('kategori_mitra', $key)->count();
            $data[] = $count;
            $labels[] = $label;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kerja Sama',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(16, 185, 129, 0.75)',  // Pemerintah - Hijau
                        'rgba(59, 130, 246, 0.75)',   // Swasta - Biru
                        'rgba(245, 158, 11, 0.75)',   // Universitas - Amber
                        'rgba(107, 114, 128, 0.75)',  // Lainnya - Abu-abu
                    ],
                    'borderColor' => [
                        '#10b981',
                        '#3b82f6',
                        '#f59e0b',
                        '#6b7280',
                    ],
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
