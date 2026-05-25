<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KerjasamaStatsOverview extends BaseWidget
{
    use HasWidgetShield;

    protected function getStats(): array
    {
        $totalMou = Kerjasama::query()->where('tipe', 'MoU')->count();
        $totalMoa = Kerjasama::query()->where('tipe', 'MoA')->count();
        $totalAktif = Kerjasama::query()->where('status', 'aktif')->count();

        $criticalCount = Kerjasama::query()->expiringSoon()->count();

        return [
            Stat::make('Total MoU (Nota Kesepahaman)', $totalMou)
                ->description('Jumlah payung hukum utama')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
            Stat::make('Total MoA (Perjanjian Kerja Sama)', $totalMoa)
                ->description('Jumlah kesepakatan tingkat operasional')
                ->descriptionIcon('heroicon-m-document-duplicate')
                ->color('info'),
            Stat::make('Kerja Sama Aktif', $totalAktif)
                ->description('Dokumen berstatus aktif saat ini')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make('Perlu Tindak Lanjut (Kritis)', $criticalCount)
                ->description('Sisa masa aktif <= 90 hari')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
