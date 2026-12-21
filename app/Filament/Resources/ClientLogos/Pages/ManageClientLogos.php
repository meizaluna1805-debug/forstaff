<?php

namespace App\Filament\Resources\ClientLogos\Pages;

use App\Filament\Resources\ClientLogos\ClientLogoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageClientLogos extends ManageRecords
{
    protected static string $resource = ClientLogoResource::class;

    public function getSubheading(): ?string
    {
        return 'Kelola logo perusahaan yang tampil di halaman Home.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Logo')
                ->icon(Heroicon::OutlinedPlus)
                ->modalHeading('Tambah Logo Klien')
                ->createAnother(false)
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->successNotificationTitle(
                    'Logo klien berhasil ditambahkan'
                ),
        ];
    }
}