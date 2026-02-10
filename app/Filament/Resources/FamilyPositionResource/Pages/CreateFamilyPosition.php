<?php

namespace App\Filament\Resources\FamilyPositionResource\Pages;

use App\Filament\Resources\FamilyPositionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFamilyPosition extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = FamilyPositionResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['name_en'], $data['name_ar']);
        return $data;
    }

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['name' => $this->data['name_en']],
            2 => ['name' => $this->data['name_ar']]
        ]);
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
