<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = NewsResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Sync the translations
        $this->record->translations()->sync([
            1 => [
                'title' => $this->data['title_en'],
                'description' => $this->data['description_en'],
                'first_text' => $this->data['first_text_en'],
                'second_text' => $this->data['second_text_en'],
            ],
            2 => [
                'title' => $this->data['title_ar'],
                'description' => $this->data['description_ar'],
                'first_text' => $this->data['first_text_ar'],
                'second_text' => $this->data['second_text_ar'],
            ],
        ]);

        // Save wedding images if category is 3 (Wedding)
        if ($this->record->category_id == 3 && isset($this->data['wedding_images'])) {
            foreach ($this->data['wedding_images'] as $image) {
                $this->record->images()->create([
                    'image' => $image,
                ]);
            }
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
