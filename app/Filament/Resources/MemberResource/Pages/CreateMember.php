<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMember extends CreateRecord
{
    protected static string $resource = MemberResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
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

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
