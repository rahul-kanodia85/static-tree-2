<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use App\Models\Media;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateProduct extends CreateRecord
{
    /**
     * @var string
     */
    protected static string $resource = ProductResource::class;

    /**
     * @var array
     */
    protected $formMediaData = [];

    /**
     * @param array $data
     * @return array
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store media data for afterCreate - Filament might remove it from $data
        $this->formMediaData = $data['media'] ?? [];
        // Don't save media directly to the model - we'll handle it in afterCreate
        unset($data['media']);
        return $data;
    }

    /**
     * @return void
     */
    protected function afterCreate(): void
    {
        // Save media files if provided
        $mediaData = $this->formMediaData ?? $this->data['media'] ?? [];
        
        if (is_array($mediaData) && !empty($mediaData)) {
            foreach ($mediaData as $mediaItem) {
                if (isset($mediaItem['attachment']) && $mediaItem['attachment']) {
                    $filePath = $mediaItem['attachment'];
                    
                    // Handle both array and string formats
                    if (is_array($filePath)) {
                        $filePath = $filePath[0] ?? null;
                    }
                    
                    // Only process if we have a valid file path
                    if ($filePath && is_string($filePath)) {
                        // Normalize path (remove leading slash if present)
                        $filePath = ltrim($filePath, '/');
                        
                        Media::create([
                            'mediable_id' => $this->record->id,
                            'mediable_type' => Product::class,
                            'attachment' => $filePath,
                            'attachment_type' => 'image',
                        ]);
                    }
                }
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

