<?php

namespace App\Filament\Resources\HrSolutions\Pages;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use App\Filament\Resources\HrSolutions\Schemas\HrSolutionForm;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Icons\Heroicon;

class CreateHrSolution extends CreateRecord
{
    protected static string $resource = HrSolutionResource::class;

    protected static bool $canCreateAnother = false;

    public function getSubheading(): ?string
    {
        return 'Add a solution card to the Forstaff Home page.';
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCancelFormAction(),

            $this->getCreateFormAction()
                ->label('Create')
                ->icon(Heroicon::OutlinedPlus),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return HrSolutionForm::normalizeIconData($data);
    }

    protected function getRedirectUrl(): string
    {
        return HrSolutionResource::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'HR Solution created successfully';
    }
}