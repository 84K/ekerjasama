<?php

namespace App\Filament\Resources\KerjasamaResource\Pages;

use App\Filament\Resources\KerjasamaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKerjasama extends EditRecord
{
    protected static string $resource = KerjasamaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('cetak_profil')
                ->label('Cetak Profil (PDF)')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(function () {
                    $record = $this->record;
                    $record->load(['pics', 'realisasis', 'lampirans']);
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.profil', ['kerjasama' => $record]);

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        'profil-kerjasama-'.\Illuminate\Support\Str::slug($record->judul_kerjasama).'.pdf'
                    );
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
