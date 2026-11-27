<?php

namespace App\Filament\Resources\HrSolutions\Pages;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHrSolutions extends ListRecords
{
    protected static string $resource = HrSolutionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
