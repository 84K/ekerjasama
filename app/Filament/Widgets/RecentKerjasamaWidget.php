<?php

namespace App\Filament\Widgets;

use App\Models\Kerjasama;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentKerjasamaWidget extends BaseWidget
{
    use HasWidgetShield;

    protected static ?string $heading = 'Daftar Kerja Sama Terbaru';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Kerjasama::query()->latest()->limit(5)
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
                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date('d/m/Y'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'berakhir' => 'danger',
                        'proses' => 'primary',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('edit')
                    ->label('Ubah')
                    ->url(fn (Kerjasama $record): string => route('filament.admin.resources.kerjasamas.edit', $record))
                    ->icon('heroicon-m-pencil-square')
                    ->button()
                    ->size('sm'),
            ]);
    }
}
