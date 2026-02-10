<?php

namespace App\Filament\Resources\RequestedServiceCategoryResource\Pages;

use App\Enums\CategoryTypes;
use App\Filament\Resources\RequestedServiceCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRequestedServiceCategory extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = RequestedServiceCategoryResource::class;

    /**
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        unset($data['name_en'], $data['name_ar']);
        $data['type'] = CategoryTypes::REQUESTED_SERVICE->value;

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
