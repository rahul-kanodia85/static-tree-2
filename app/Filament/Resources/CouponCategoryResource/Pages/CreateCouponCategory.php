<?php

namespace App\Filament\Resources\CouponCategoryResource\Pages;

use App\Filament\Resources\CouponCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCouponCategory extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = CouponCategoryResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['name' => $this->data['name_en']],
            2 => ['name' => $this->data['name_ar']],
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
