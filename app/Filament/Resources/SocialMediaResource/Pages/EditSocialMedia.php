<?php

namespace App\Filament\Resources\SocialMediaResource\Pages;

use App\Filament\Resources\SocialMediaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSocialMedia extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = SocialMediaResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $news = $this->record;

        // Get the translations for all translatable fields
        $data['title_en'] = $news->title('en') ?? '';
        $data['title_ar'] = $news->title('ar') ?? '';

        return $data;
    }

    /**
     * @return void
     */
    protected function afterSave(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => ['title' => $this->data['title_en']],
            2 => ['title' => $this->data['title_ar']],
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
