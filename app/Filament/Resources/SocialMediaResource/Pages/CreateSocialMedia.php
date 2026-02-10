<?php

namespace App\Filament\Resources\SocialMediaResource\Pages;

use App\Filament\Resources\SocialMediaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSocialMedia extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = SocialMediaResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['title' => $this->data['title_en']],
            2 => ['title' => $this->data['title_ar']],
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
