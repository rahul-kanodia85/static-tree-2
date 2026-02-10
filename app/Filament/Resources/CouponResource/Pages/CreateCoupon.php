<?php

namespace App\Filament\Resources\CouponResource\Pages;

use App\Filament\Resources\CouponResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCoupon extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = CouponResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => [
                'title' => $this->data['title_en'],
                'description' => $this->data['description_en'] ?? null,
            ],
            2 => [
                'title' => $this->data['title_ar'],
                'description' => $this->data['description_ar'] ?? null,
            ],
        ]);

        // Attach family members if not applied for all
        if (!$this->record->applied_for_all && isset($this->data['family_members'])) {
            $this->record->members()->attach($this->data['family_members']);
        }
    }

    /**
     * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
