<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    public function mutateFormDataBeforeFill(array $data): array
    {
        $member = $this->record;

        $data['socialMedia'] = $member->socialMedia->map(function ($sm) {
            return [
                'social_media_id' => $sm->id,                  // FK
                'link_value' => $sm->pivot->link_value,  // pivot
                'status' => $sm->pivot->status,      // pivot
            ];
        })->toArray();

        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        $syncData = collect($this->data['socialMedia'] ?? [])
            ->mapWithKeys(fn($socialMedia) => [
                $socialMedia['social_media_id'] => [
                    'link_value' => $socialMedia['link_value'],
                    'status' => $socialMedia['status'],
                ]
            ])
            ->toArray();

        $this->record->socialMedia()->sync($syncData);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
