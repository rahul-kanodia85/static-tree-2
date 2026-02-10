<?php

namespace App\Filament\Resources\CouponCategoryResource\Pages;

use App\Filament\Resources\CouponCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCouponCategory extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = CouponCategoryResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $couponCategory = $this->record;

        // Get the translations for all translatable fields
        $data['name_en'] = $couponCategory->name('en') ?? '';
        $data['name_ar'] = $couponCategory->name('ar') ?? '';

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
            2 => ['name' => $this->data['name_ar']],
        ]);
    }

    /**
     * @return array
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
