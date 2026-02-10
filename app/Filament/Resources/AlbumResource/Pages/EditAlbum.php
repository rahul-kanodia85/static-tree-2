<?php

namespace App\Filament\Resources\AlbumResource\Pages;

use App\Filament\Resources\AlbumResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAlbum extends EditRecord
{
    /**
     * @var string
     */
    protected static string $resource = AlbumResource::class;

    /**
     * @param array $data
     * @return array|mixed[]
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Get the current record
        $album = $this->record;

        // Get the translations for all translatable fields
        $data['name_en'] = $album->name('en') ?? '';
        $data['name_ar'] = $album->name('ar') ?? '';
        $data['description_en'] = $album->description('en') ?? '';
        $data['description_ar'] = $album->description('ar') ?? '';

        // Get existing album files
        $data['album_files'] = $album->files()->pluck('file')->toArray();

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
                'name' => $this->data['name_en'],
                'description' => $this->data['description_en'] ?? null,
            ],
            2 => [
                'name' => $this->data['name_ar'],
                'description' => $this->data['description_ar'] ?? null,
            ],
        ]);

        // Update album files
        $existingFiles = $this->record->files()->pluck('file')->toArray();
        $newFiles = $this->data['album_files'] ?? [];

        // Delete files that are no longer in the form
        $filesToDelete = array_diff($existingFiles, $newFiles);
        if (!empty($filesToDelete)) {
            $this->record->files()->whereIn('file', $filesToDelete)->delete();
        }

        // Add new files
        $filesToAdd = array_diff($newFiles, $existingFiles);
        foreach ($filesToAdd as $file) {
            $this->record->files()->create([
                'file' => $file,
            ]);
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
