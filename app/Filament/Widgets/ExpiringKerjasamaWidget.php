<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ExpiringKerjasamaWidget extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Peringatan Kerja Sama Kadaluwarsa (<= 90 Hari)';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Kerjasama::query()
                    ->expiringSoon()
                    ->orderBy('tanggal_berakhir', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'MoU' => 'info',
                        'MoA' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('judul_kerjasama')
                    ->label('Judul Kerja Sama')
                    ->wrap(),
                Tables\Columns\TextColumn::make('mitra')
                    ->label('Mitra'),
                Tables\Columns\TextColumn::make('tanggal_berakhir')
                    ->label('Tanggal Berakhir')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('sisa_hari')
                    ->label('Sisa Masa Aktif')
                    ->getStateUsing(function (Kerjasama $record): string {
                        if (! $record->tanggal_berakhir) {
                            return '-';
                        }
                        $now = Carbon::now()->startOfDay();
                        $expiry = Carbon::parse($record->tanggal_berakhir)->startOfDay();
                        $diff = $now->diffInDays($expiry, false);

                        return $diff >= 0 ? $diff.' hari lagi' : 'Lewat '.abs($diff).' hari';
                    })
                    ->badge()
                    ->color(function (Kerjasama $record): string {
                        if (! $record->tanggal_berakhir) {
                            return 'gray';
                        }
                        $now = Carbon::now()->startOfDay();
                        $expiry = Carbon::parse($record->tanggal_berakhir)->startOfDay();
                        $diff = $now->diffInDays($expiry, false);

                        if ($diff < 0 || $diff <= 30) {
                            return 'danger';
                        }

                        return 'warning';
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Tindak Lanjut')
                    ->url(fn (Kerjasama $record): string => route('filament.admin.resources.kerjasamas.edit', $record))
                    ->icon('heroicon-m-arrow-path')
                    ->button()
                    ->color('danger')
                    ->size('sm'),
            ]);
    }
}
