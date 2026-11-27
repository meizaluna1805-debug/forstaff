<?php

namespace App\Filament\Resources\HrSolutions\Pages;

use App\Filament\Resources\HrSolutions\HrSolutionResource;
use App\Filament\Resources\HrSolutions\Schemas\HrSolutionForm;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditHrSolution extends EditRecord
{
    protected static string $resource = HrSolutionResource::class;

    public function getSubheading(): ?string
    {
        return 'Update the solution card and its display settings.';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->requiresConfirmation(),
        ];
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCancelFormAction()
                ->label('Cancel')
                ->url(HrSolutionResource::getUrl('index')),

            $this->getSaveFormAction()
                ->label('Save changes')
                ->icon(Heroicon::OutlinedCheck),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return HrSolutionForm::normalizeIconData($data);
    }

    protected function getRedirectUrl(): string
    {
        return HrSolutionResource::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'HR Solution updated successfully';
    }
}