<?php

namespace App\Filament\Resources\HomeStatistics\Pages;

use App\Filament\Resources\HomeStatistics\HomeStatisticResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;

class ManageHomeStatistics extends ManageRecords
{
    protected static string $resource = HomeStatisticResource::class;

    public function getSubheading(): ?string
    {
        return 'Kelola angka statistik yang tampil di halaman Home.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Statistik')
                ->icon(Heroicon::OutlinedPlus)
                ->modalHeading('Tambah Statistik')
                ->createAnother(false)
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->successNotificationTitle(
                    'Statistik berhasil ditambahkan'
                ),
        ];
    }
}