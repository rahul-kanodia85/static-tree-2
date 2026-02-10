<?php

namespace App\Filament\Resources\CouponResource\Pages;

use App\Filament\Resources\CouponResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCoupon extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = CouponResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $coupon = $this->record;

        // Get the translations for all translatable fields
        $data['title_en'] = $coupon->title('en') ?? '';
        $data['title_ar'] = $coupon->title('ar') ?? '';
        $data['description_en'] = $coupon->description('en') ?? '';
        $data['description_ar'] = $coupon->description('ar') ?? '';

        // Get the selected family members
        $data['family_members'] = $coupon->members()->pluck('members.id')->toArray();

        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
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

        // Sync family members if not applied for all
        if (!$this->record->applied_for_all) {
            $this->record->members()->sync($this->data['family_members'] ?? []);
        } else {
            // If applied for all, detach all members
            $this->record->members()->detach();
        }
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
