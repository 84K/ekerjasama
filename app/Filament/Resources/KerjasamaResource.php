<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KerjasamaResource\Pages;
use App\Filament\Resources\KerjasamaResource\RelationManagers;
use App\Models\Kerjasama;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KerjasamaResource extends Resource
{
    protected static ?string $model = Kerjasama::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    private static function getStatusOptions(): array
    {
        return [
            'aktif' => 'Aktif',
            'berakhir' => 'Berakhir',
            'proses' => 'Proses',
        ];
    }

    private static function getTipeOptions(): array
    {
        return [
            'MoU' => 'MoU (Nota Kesepahaman)',
            'MoA' => 'MoA (Perjanjian Kerja Sama)',
        ];
    }

    private static function getKategoriMitraOptions(): array
    {
        return [
            'pemerintah' => 'Pemerintah',
            'swasta' => 'Swasta / Industri',
            'universitas' => 'Perguruan Tinggi',
            'lainnya' => 'Lainnya',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Utama Kerja Sama')
                    ->schema([
                        Forms\Components\Select::make('tipe')
                            ->options(self::getTipeOptions())
                            ->required()
                            ->live()
                            ->default('MoU'),
                        Forms\Components\Select::make('parent_id')
                            ->label('MoU Induk')
                            ->relationship('parent', 'judul_kerjasama', fn ($query) => $query->where('tipe', 'MoU'))
                            ->searchable()
                            ->preload()
                            ->visible(fn (Forms\Get $get) => $get('tipe') === 'MoA')
                            ->required(fn (Forms\Get $get) => $get('tipe') === 'MoA'),
                        Forms\Components\TextInput::make('nomor_dokumen')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('judul_kerjasama')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('mitra')
                            ->required(),
                        Forms\Components\Select::make('kategori_mitra')
                            ->options(self::getKategoriMitraOptions())
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_mulai')
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_berakhir')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options(self::getStatusOptions())
                            ->required()
                            ->default('proses'),
                        Forms\Components\Textarea::make('ringkasan')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Lampiran Berkas Dokumen')
                    ->schema([
                        Forms\Components\Repeater::make('lampirans')
                            ->relationship('lampirans')
                            ->schema([
                                Forms\Components\TextInput::make('nama_lampiran')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\FileUpload::make('file_path')
                                    ->label('Berkas Dokumen')
                                    ->directory('lampiran-kerjasama')
                                    ->visibility('private')
                                    ->required()
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                        'application/msword',
                                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                    ]),
                            ])
                            ->columns(2)
                            ->grid(2)
                            ->defaultItems(0)
                            ->createItemButtonLabel('Tambah Lampiran Berkas'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'MoU' => 'info',
                        'MoA' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('judul_kerjasama')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('mitra')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kategori_mitra')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => self::getKategoriMitraOptions()[$state] ?? $state)
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'berakhir' => 'danger',
                        'proses' => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_berakhir')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('lampirans_count')
                    ->counts('lampirans')
                    ->label('Lampiran')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tipe')
                    ->options(self::getTipeOptions()),
                Tables\Filters\SelectFilter::make('kategori_mitra')
                    ->options(self::getKategoriMitraOptions()),
                Tables\Filters\SelectFilter::make('status')
                    ->options(self::getStatusOptions()),
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_profil')
                    ->label('Cetak Profil')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->action(function (Kerjasama $record) {
                        $record->load(['pics', 'realisasis', 'lampirans']);
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.profil', ['kerjasama' => $record]);

                        return response()->streamDownload(
                            fn () => print ($pdf->output()),
                            'profil-kerjasama-'.\Illuminate\Support\Str::slug($record->judul_kerjasama).'.pdf'
                        );
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->headerActions([
                Tables\Actions\Action::make('cetak_laporan')
                    ->label('Cetak Laporan PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->action(function ($livewire) {
                        $records = $livewire->getFilteredTableQuery()->with(['lampirans', 'realisasis'])->get();
                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.laporan', ['kerjasamas' => $records]);

                        return response()->streamDownload(
                            fn () => print ($pdf->output()),
                            'laporan-rekapitulasi-kerjasama-'.now()->format('Y-m-d').'.pdf'
                        );
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PicsRelationManager::class,
            RelationManagers\RealisasisRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKerjasamas::route('/'),
            'create' => Pages\CreateKerjasama::route('/create'),
            'edit' => Pages\EditKerjasama::route('/{record}/edit'),
        ];
    }
}
