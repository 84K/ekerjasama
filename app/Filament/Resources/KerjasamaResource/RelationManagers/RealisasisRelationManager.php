<?php

namespace App\Filament\Resources\KerjasamaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RealisasisRelationManager extends RelationManager
{
    protected static string $relationship = 'realisasis';

    protected static ?string $title = 'Realisasi Kegiatan';

    protected static ?string $modelLabel = 'Realisasi Kegiatan';

    protected static ?string $pluralModelLabel = 'Realisasi Kegiatan';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('judul_kegiatan')
                    ->label('Judul Kegiatan')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('tanggal_kegiatan')
                    ->label('Tanggal Kegiatan')
                    ->required(),
                Forms\Components\TextInput::make('anggaran')
                    ->label('Anggaran')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0),
                Forms\Components\FileUpload::make('bukti_kegiatan')
                    ->label('Bukti Kegiatan')
                    ->directory('bukti-kegiatan')
                    ->visibility('private')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('judul_kegiatan')
            ->columns([
                Tables\Columns\TextColumn::make('judul_kegiatan')
                    ->label('Judul Kegiatan')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('tanggal_kegiatan')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('anggaran')
                    ->label('Anggaran')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                Tables\Columns\IconColumn::make('bukti_kegiatan')
                    ->label('Bukti')
                    ->boolean()
                    ->state(fn ($record): bool => filled($record->bukti_kegiatan)),
            ])
            ->defaultSort('tanggal_kegiatan', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Realisasi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
