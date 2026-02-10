<?php

namespace App\Filament\Resources\ServiceInstitutionCategoryResource\Pages;

use App\Filament\Resources\ServiceInstitutionCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditServiceInstitutionCategory extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = ServiceInstitutionCategoryResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $category = $this->record;

        // Get the translations for all translatable fields
        $data['name_en'] = $category->name('en') ?? '';
        $data['name_ar'] = $category->name('ar') ?? '';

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
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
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
