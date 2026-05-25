<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class EndedKerjasamaWidget extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Kerja Sama Berstatus Berakhir';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Kerjasama::query()
                    ->where('status', 'berakhir')
                    ->orderByDesc('tanggal_berakhir')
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
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('mitra')
                    ->label('Mitra')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_berakhir')
                    ->label('Tanggal Berakhir')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('berakhir_sejak')
                    ->label('Berakhir Sejak')
                    ->getStateUsing(function (Kerjasama $record): string {
                        if (! $record->tanggal_berakhir) {
                            return '-';
                        }

                        $expiry = Carbon::parse($record->tanggal_berakhir)->startOfDay();
                        $diff = $expiry->diffInDays(now()->startOfDay(), false);

                        return $diff > 0 ? $diff.' hari lalu' : 'Hari ini';
                    })
                    ->badge()
                    ->color('danger'),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Lihat Detail')
                    ->url(fn (Kerjasama $record): string => route('filament.admin.resources.kerjasamas.edit', $record))
                    ->icon('heroicon-m-eye')
                    ->button()
                    ->size('sm'),
            ]);
    }
}
