<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNews extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = NewsResource::class;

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
        $data['description_en'] = $news->description('en') ?? '';
        $data['description_ar'] = $news->description('ar') ?? '';
        $data['first_text_en'] = $news->first_text('en') ?? '';
        $data['first_text_ar'] = $news->first_text('ar') ?? '';
        $data['second_text_en'] = $news->second_text('en') ?? '';
        $data['second_text_ar'] = $news->second_text('ar') ?? '';

        // Get existing wedding images if category is 3
        if ($news->category_id == 3) {
            $data['wedding_images'] = $news->images()->pluck('image')->toArray();
        }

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

        // Handle wedding images if category is 3 (Wedding)
        if ($this->record->category_id == 3) {
            // Delete all existing images and create new ones
            // This approach is simpler than trying to determine which images were added/removed
            $this->record->images()->delete();

            if (isset($this->data['wedding_images'])) {
                foreach ($this->data['wedding_images'] as $image) {
                    $this->record->images()->create([
                        'image' => $image,
                    ]);
                }
            }
        } else {
            // If category is not 3, delete any existing images
            $this->record->images()->delete();
        }
    }

    /**
     * @return array|Actions\Action[]|Actions\ActionGroup[]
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
