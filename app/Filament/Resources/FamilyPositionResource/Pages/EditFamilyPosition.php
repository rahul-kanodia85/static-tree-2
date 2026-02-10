<?php

namespace App\Filament\Resources\FamilyPositionResource\Pages;

use App\Filament\Resources\FamilyPositionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFamilyPosition extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = FamilyPositionResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $familyPosition = $this->record;

        // Get the translations for all translatable fields
        $data['name_en'] = $familyPosition->name('en') ?? '';
        $data['name_ar'] = $familyPosition->name('ar') ?? '';

        return $data;
    }

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['name_en'], $data['name_ar']);
        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['name' => $this->data['name_en']],
            2 => ['name' => $this->data['name_ar']]
        ]);
    }

    /**
     * @return array|Actions\Action[]|Actions\ActionGroup[]
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
