<?php

namespace App\Filament\Resources\AlbumResource\Pages;

use App\Filament\Resources\AlbumResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAlbum extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = AlbumResource::class;

    /**
     * @return void
     */
    protected function afterCreate(): void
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

        // Create album files if any
        if (isset($this->data['album_files']) && is_array($this->data['album_files'])) {
            foreach ($this->data['album_files'] as $file) {
                $this->record->files()->create([
                    'file' => $file,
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
